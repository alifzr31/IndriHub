<?php

namespace App\Http\Controllers;

use App\Models\FollowUpCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FollowUpCustomerController extends Controller
{
    /**
     * Display a listing of the follow-ups (including the create form).
     */
    public function index(Request $request)
    {
        Gate::authorize('show-follow-up');

        $query = FollowUpCustomer::with('customer');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $sortField = $request->input('sort', 'follow_up_date');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSortFields = ['follow_up_date', 'status', 'item_request'];
        $query->sortable($sortField, $sortDirection, $allowedSortFields, 'follow_up_date', 'desc');

        $perPage = $request->input('per_page', 15);
        $followUps = $query->paginate($perPage)->withQueryString();

        return view('follow_up_customers.index', compact('followUps', 'sortField', 'sortDirection'));
    }

    /**
     * Store a newly created follow-up in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-follow-up');

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'follow_up_date' => 'required|date',
            'status' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\FollowUpStatus::class)],
            'item_request' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        FollowUpCustomer::create($validated);

        return redirect()->route('follow-ups.index')->with('success', 'Catatan follow up berhasil disimpan.');
    }

    /**
     * Mark follow-up as done.
     */
    public function markDone(FollowUpCustomer $followUpCustomer)
    {
        Gate::authorize('edit-follow-up');

        $followUpCustomer->update(['status' => \App\Enums\FollowUpStatus::FOLLOWED_UP]);

        return redirect()->route('follow-ups.index')->with('success', 'Status berhasil diubah menjadi Sudah Follow Up.');
    }

    /**
     * Remove the specified follow-up from storage.
     */
    public function destroy(FollowUpCustomer $followUpCustomer)
    {
        Gate::authorize('delete-follow-up');

        $followUpCustomer->delete();

        return redirect()->route('follow-ups.index')->with('success', 'Catatan follow up berhasil dihapus.');
    }
}
