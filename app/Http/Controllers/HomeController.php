<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Handle the incoming request and redirect to the appropriate module based on permissions.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // Check permissions in the exact order of the sidebar
        if ($user->can('show-dashboard')) {
            return redirect()->route('dashboard');
        } elseif ($user->can('show-product-catalog')) {
            return redirect()->route('product-catalog.index');
        } elseif ($user->can('show-todo')) {
            return redirect()->route('todos.index');
        } elseif ($user->can('show-store-channel')) {
            return redirect()->route('marketplace-store-channels.index');
        } elseif ($user->can('show-campaign')) {
            return redirect()->route('campaigns.index');
        } elseif ($user->can('show-offline-sale')) {
            return redirect()->route('offline-sales.index');
        } elseif ($user->can('show-online-sale')) {
            return redirect()->route('online-sales.index');
        } elseif ($user->can('show-product-category')) {
            return redirect()->route('product-categories.index');
        } elseif ($user->can('show-product')) {
            return redirect()->route('products.index');
        } elseif ($user->can('show-customer')) {
            return redirect()->route('customers.index');
        } elseif ($user->can('show-follow-up')) {
            return redirect()->route('follow-ups.index');
        } elseif ($user->can('show-ads-report')) {
            return redirect()->route('ads-reports.index');
        } elseif ($user->can('show-social-media-report')) {
            return redirect()->route('social-media-reports.index');
        } elseif ($user->can('show-social-media-target')) {
            return redirect()->route('social-media-targets.index');
        } elseif ($user->can('show-user')) {
            return redirect()->route('users.index');
        } elseif ($user->can('show-role')) {
            return redirect()->route('roles.index');
        }

        // If no permissions match, show the empty state view
        return view('errors.no-access');
    }
}
