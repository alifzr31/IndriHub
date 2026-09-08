<?php

namespace App\Http\Controllers;

use App\Models\SocialMediaTarget;
use App\Enums\SocialMediaPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SocialMediaTargetController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('show-social-media-target');

        $query = SocialMediaTarget::query();

        if ($request->filled('month')) {
            $month = $request->month; // e.g. 2023-10
            $query->whereYear('target_month', substr($month, 0, 4))
                ->whereMonth('target_month', substr($month, 5, 2));
        }

        $sortField = $request->get('sort', 'target_month');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = [
            'target_month',
            'social_media_platform_name',
            'target_audiences',
            'target_visitors'
        ];

        $targets = $query->sortable($sortField, $sortDirection, $allowedSorts, 'target_month', 'desc')->paginate(25)->withQueryString();

        return view('social_media_targets.index', [
            'targets' => $targets,
            'sortField' => $sortField,
            'sortDirection' => $sortDirection
        ]);
    }

    public function create()
    {
        Gate::authorize('create-social-media-target');

        return view('social_media_targets.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create-social-media-target');

        $validated = $request->validate([
            'target_month' => 'required|date_format:Y-m',
            'social_media_platform_name' => 'required|string',
            'target_audiences' => 'required|numeric|min:0',
            'target_visitors' => 'required|numeric|min:0',
            'target_uploads' => 'required|numeric|min:0',
            'target_likes' => 'required|numeric|min:0',
        ]);

        $platformEnum = SocialMediaPlatform::tryFrom($validated['social_media_platform_name']);
        if (!$platformEnum) {
            return back()->withInput()->with('error', 'Platform tidak valid.');
        }

        $date = $validated['target_month'] . '-01';

        $exists = SocialMediaTarget::where('target_month', $date)
            ->where('social_media_platform_name', $platformEnum->value)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Target untuk bulan dan platform tersebut sudah ada.');
        }

        $target = new SocialMediaTarget();
        $target->target_month = $date;
        $target->social_media_platform_name = $platformEnum->value;
        $target->target_audiences = $validated['target_audiences'];
        $target->target_visitors = $validated['target_visitors'];
        $target->target_uploads = $validated['target_uploads'];
        $target->target_likes = $validated['target_likes'];
        $target->save();

        return redirect()->route('social-media-targets.index')->with('success', 'Target KPI berhasil ditambahkan.');
    }

    public function edit(SocialMediaTarget $socialMediaTarget)
    {
        Gate::authorize('edit-social-media-target');

        return view('social_media_targets.edit', compact('socialMediaTarget'));
    }

    public function update(Request $request, SocialMediaTarget $socialMediaTarget)
    {
        Gate::authorize('edit-social-media-target');

        $validated = $request->validate([
            'target_audiences' => 'required|numeric|min:0',
            'target_visitors' => 'required|numeric|min:0',
            'target_uploads' => 'required|numeric|min:0',
            'target_likes' => 'required|numeric|min:0',
        ]);

        $socialMediaTarget->target_audiences = $validated['target_audiences'];
        $socialMediaTarget->target_visitors = $validated['target_visitors'];
        $socialMediaTarget->target_uploads = $validated['target_uploads'];
        $socialMediaTarget->target_likes = $validated['target_likes'];
        $socialMediaTarget->save();

        return redirect()->route('social-media-targets.index')->with('success', 'Target KPI berhasil diperbarui.');
    }

    public function destroy(SocialMediaTarget $socialMediaTarget)
    {
        Gate::authorize('delete-social-media-target');

        $socialMediaTarget->delete();

        return redirect()->route('social-media-targets.index')->with('success', 'Target KPI berhasil dihapus.');
    }
}
