<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WeddingEvent;
use Illuminate\Http\Request;

class WeddingEventController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $status = $request->input('status', '');
        $eventDate = $request->input('event_date', '');

        $query = WeddingEvent::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title_km', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($eventDate !== '') {
            $query->whereDate('starts_at', $eventDate);
        }

        $events = $query
            ->orderBy('sort_order')
            ->orderBy('starts_at')
            ->paginate(10)
            ->withQueryString();

        // Global statistics (not affected by filters)
        $totalEvents = WeddingEvent::count();

        $publishedEvents = WeddingEvent::where(
            'is_published',
            true
        )->count();

        $draftEvents = WeddingEvent::where(
            'is_published',
            false
        )->count();

        return view('admin.events.index', compact(
            'events',
            'totalEvents',
            'publishedEvents',
            'draftEvents',
            'search',
            'status',
            'eventDate'
        ));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_km' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_km' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        WeddingEvent::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Wedding event created successfully.');
    }

    public function show(WeddingEvent $event)
    {
        return view('admin.events.show', compact('event'));
    }

    public function edit(WeddingEvent $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, WeddingEvent $event)
    {
        $validated = $request->validate([
            'title_km' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_km' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
            'location' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Wedding event updated successfully.');
    }

    public function destroy(WeddingEvent $event)
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Wedding event deleted successfully.');
    }
}
