<?php

namespace App\Services\Finance;

use App\Models\FinanceTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class SharedFinanceService
{
    /**
     * Canonical owner for shared finance settings.
     */
    public const OWNER_ID = 1;

    /**
     * Users allowed to access shared finance.
     */
    public const USER_IDS = [1, 2];

    public function ownerId(): int
    {
        return self::OWNER_ID;
    }

    public function userIds(): array
    {
        return self::USER_IDS;
    }

    public function authorize(): void
    {
        abort_unless(
            Auth::check() && in_array(
                (int) Auth::id(),
                self::USER_IDS,
                true
            ),
            403,
            'You are not authorized to access shared finance.'
        );
    }

    /**
     * Transactions created by either shared user.
     */
    public function transactions(): Builder
    {
        $this->authorize();

        return FinanceTransaction::query()
            ->whereIn('user_id', self::USER_IDS);
    }
}
