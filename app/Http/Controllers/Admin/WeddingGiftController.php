<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\FinanceCategory;
use App\Models\FinanceExchangeRate;
use App\Models\FinancePaymentMethod;
use App\Models\FinanceTransaction;
use App\Models\WeddingGift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WeddingGiftController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $query = WeddingGift::with(['guest', 'paymentMethod'])
            ->where('user_id', $userId);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('guest', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('gift_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('gift_date', '<=', $request->to);
        }

        $gifts = $query->latest('gift_date')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total_gifts' => WeddingGift::where('user_id', $userId)->count(),
            'total_usd' => WeddingGift::where('user_id', $userId)->sum('total_usd_snapshot'),
            'total_usd_original' => WeddingGift::where('user_id', $userId)->sum('amount_usd'),
            'total_khr' => WeddingGift::where('user_id', $userId)->sum('amount_khr'),
            'total_guests' => Guest::count(),
        ];

        return view('admin.gifts.index', compact('gifts', 'summary'));
    }

    public function create()
    {
        $guests = Guest::whereDoesntHave('photos') // replaced below by gift exclusion
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'phone', 'guest_side']);

        $alreadyGifted = WeddingGift::pluck('guest_id')->all();

        $guests = Guest::whereNotIn('id', $alreadyGifted)
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'phone', 'guest_side']);

        $paymentMethods = FinancePaymentMethod::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.gifts.create', compact(
            'guests',
            'paymentMethods'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validateGift($request);

        DB::transaction(function () use ($request, $data) {
            $userId = $request->user()->id;

            // Existing guest or create new guest
            if ($request->filled('new_guest_name')) {
                $request->validate([
                    'new_guest_name' => ['required', 'string', 'max:255'],
                    'new_guest_phone' => ['nullable', 'string', 'max:30'],
                    'new_guest_side' => ['required', 'in:groom,bride'],
                    'new_guest_count' => ['required', 'integer', 'min:1', 'max:20'],
                ]);

                $guest = Guest::create([
                    'full_name' => $request->new_guest_name,
                    'phone' => $request->new_guest_phone,
                    'guest_side' => $request->new_guest_side,
                    'guest_count' => $request->new_guest_count,
                    'rsvp_status' => 'pending',
                    'invitation_code' => $this->generateInvitationCode(),
                ]);
            } else {
                $guest = Guest::findOrFail($data['guest_id']);
            }

            if (WeddingGift::where('guest_id', $guest->id)->exists()) {
                throw ValidationException::withMessages([
                    'guest_id' => 'This guest already has a gift record.',
                ]);
            }

            $rate = $this->currentExchangeRate($userId);

            $amountUsd = (float) ($data['amount_usd'] ?? 0);
            $amountKhr = (float) ($data['amount_khr'] ?? 0);

            $totalUsd = round(
                $amountUsd + ($amountKhr / $rate),
                2
            );

            if ($totalUsd <= 0) {
                throw ValidationException::withMessages([
                    'amount_usd' => 'Gift amount must be greater than zero.',
                ]);
            }

            $category = FinanceCategory::firstOrCreate(
                [
                    'user_id' => $userId,
                    'name' => 'Wedding Gift',
                    'type' => 'income',
                ],
                [
                    'icon' => 'gift',
                    'color' => '#16A34A',
                    'is_default' => false,
                    'is_active' => true,
                ]
            );

            $paymentMethod = null;

            if (!empty($data['payment_method_id'])) {
                $paymentMethod = FinancePaymentMethod::where('user_id', $userId)
                    ->where('is_active', true)
                    ->findOrFail($data['payment_method_id']);
            }

            // Create one Finance Income
            $transaction = FinanceTransaction::create([
                'user_id' => $userId,
                'category_id' => $category->id,
                'payment_method_id' => $paymentMethod?->id,
                'type' => 'income',
                'amount' => $totalUsd,
                'currency' => 'USD',
                'exchange_rate_snapshot' => 1,
                'amount_usd_snapshot' => $totalUsd,
                'transaction_date' => $data['gift_date'],
                'description' => 'Wedding Gift - ' . $guest->full_name,
            ]);

            WeddingGift::create([
                'user_id' => $userId,
                'guest_id' => $guest->id,
                'payment_method_id' => $paymentMethod?->id,
                'finance_transaction_id' => $transaction->id,
                'amount_usd' => $amountUsd,
                'amount_khr' => $amountKhr,
                'exchange_rate_snapshot' => $rate,
                'total_usd_snapshot' => $totalUsd,
                'gift_date' => $data['gift_date'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.gifts.index')
            ->with('success', 'Wedding gift recorded successfully.');
    }

    public function edit(WeddingGift $gift)
    {
        $this->authorizeGift($gift);

        $paymentMethods = FinancePaymentMethod::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.gifts.edit', compact(
            'gift',
            'paymentMethods'
        ));
    }

    public function update(Request $request, WeddingGift $gift)
    {
        $this->authorizeGift($gift);

        $data = $this->validateGift($request, false);

        DB::transaction(function () use ($request, $gift, $data) {
            $userId = $request->user()->id;

            $rate = $this->currentExchangeRate($userId);

            $amountUsd = (float) ($data['amount_usd'] ?? 0);
            $amountKhr = (float) ($data['amount_khr'] ?? 0);

            $totalUsd = round($amountUsd + ($amountKhr / $rate), 2);

            if ($totalUsd <= 0) {
                throw ValidationException::withMessages([
                    'amount_usd' => 'Gift amount must be greater than zero.',
                ]);
            }

            $paymentMethodId = null;

            if (!empty($data['payment_method_id'])) {
                $method = FinancePaymentMethod::where('user_id', $userId)
                    ->where('is_active', true)
                    ->findOrFail($data['payment_method_id']);

                $paymentMethodId = $method->id;
            }

            $gift->update([
                'payment_method_id' => $paymentMethodId,
                'amount_usd' => $amountUsd,
                'amount_khr' => $amountKhr,
                'exchange_rate_snapshot' => $rate,
                'total_usd_snapshot' => $totalUsd,
                'gift_date' => $data['gift_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $transaction = $gift->financeTransaction;

            if ($transaction) {
                $transaction->update([
                    'payment_method_id' => $paymentMethodId,
                    'amount' => $totalUsd,
                    'currency' => 'USD',
                    'exchange_rate_snapshot' => 1,
                    'amount_usd_snapshot' => $totalUsd,
                    'transaction_date' => $data['gift_date'],
                    'description' => 'Wedding Gift - ' . $gift->guest->full_name,
                ]);
            } else {
                $category = FinanceCategory::firstOrCreate(
                    [
                        'user_id' => $userId,
                        'name' => 'Wedding Gift',
                        'type' => 'income',
                    ],
                    [
                        'icon' => 'gift',
                        'color' => '#16A34A',
                        'is_default' => false,
                        'is_active' => true,
                    ]
                );

                $transaction = FinanceTransaction::create([
                    'user_id' => $userId,
                    'category_id' => $category->id,
                    'payment_method_id' => $paymentMethodId,
                    'type' => 'income',
                    'amount' => $totalUsd,
                    'currency' => 'USD',
                    'exchange_rate_snapshot' => 1,
                    'amount_usd_snapshot' => $totalUsd,
                    'transaction_date' => $data['gift_date'],
                    'description' => 'Wedding Gift - ' . $gift->guest->full_name,
                ]);

                $gift->update([
                    'finance_transaction_id' => $transaction->id,
                ]);
            }
        });

        return redirect()
            ->route('admin.gifts.index')
            ->with('success', 'Wedding gift updated successfully.');
    }

    public function destroy(WeddingGift $gift)
    {
        $this->authorizeGift($gift);

        DB::transaction(function () use ($gift) {
            if ($gift->financeTransaction) {
                $gift->financeTransaction->delete();
            }

            $gift->delete();
        });

        return redirect()
            ->route('admin.gifts.index')
            ->with('success', 'Wedding gift deleted successfully.');
    }

    private function validateGift(Request $request, bool $requireGuest = true): array
    {
        $rules = [
            'amount_usd' => ['nullable', 'numeric', 'min:0'],
            'amount_khr' => ['nullable', 'numeric', 'min:0'],
            'payment_method_id' => ['nullable', 'integer'],
            'gift_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];

        if ($requireGuest) {
            $rules['guest_id'] = ['nullable', 'required_without:new_guest_name', 'exists:guests,id'];
        }

        return $request->validate($rules);
    }

    private function currentExchangeRate(int $userId): float
    {
        $record = FinanceExchangeRate::where('user_id', $userId)
            ->where('base_currency', 'USD')
            ->where('target_currency', 'KHR')
            ->whereDate('effective_date', '<=', today())
            ->orderByDesc('effective_date')
            ->orderByDesc('id')
            ->first();

        if (!$record || (float) $record->rate <= 0) {
            throw ValidationException::withMessages([
                'amount_khr' => 'Please configure a valid USD/KHR exchange rate first.',
            ]);
        }

        return (float) $record->rate;
    }

    private function authorizeGift(WeddingGift $gift): void
    {
        abort_unless($gift->user_id === auth()->id(), 403);
    }

    private function generateInvitationCode(): string
    {
        do {
            $code = 'WED-' . Str::upper(Str::random(8));
        } while (Guest::where('invitation_code', $code)->exists());

        return $code;
    }
}
