<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Guest, MaintenanceIssue, Property, Sale, Watchmen};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /* -- dashboard page -- */
    public function index()
    {
        if (Auth::guard('admin')->check()) {
            return $this->adminDashboard();
        }

        if (Auth::guard('watchmen')->check()) {
            return $this->watchmenDashboard();
        }

        return $this->salesDashboard();
    }

    protected function adminDashboard()
    {
        $propertyCount = Property::count();
        $watchmenCount = Watchmen::count();
        $guestCount = Guest::count();
        $salesCount = Sale::count();
        $checkedInCount = Guest::where('is_checked_in', true)->count();
        $awaitingCheckInCount = Guest::where('is_checked_in', false)->count();
        $openMaintenanceCount = MaintenanceIssue::whereIn('status', ['pending', 'in_progress'])->count();
        $todayArrivalsCount = Guest::whereDate('check_in_date', today())->count();

        $dashboard = [
            'role' => 'admin',
            'theme' => 'dashboard-theme--admin',
            'page_title' => 'Dashboard',
            'hero_badge' => 'Administrator overview',
            'hero_title' => 'Operations Command Center',
            'hero_text' => 'Track properties, staffing, and guest movement from one polished overview built for daily decision-making.',
            'home_url' => route('admin.dashboard'),
            'stats' => [
                ['label' => 'Total Properties', 'value' => $propertyCount, 'icon' => 'fa-building', 'tone' => 'sky', 'caption' => 'Across your portfolio'],
                ['label' => 'Watchmen', 'value' => $watchmenCount, 'icon' => 'fa-user-shield', 'tone' => 'rose', 'caption' => 'On-ground support team'],
                ['label' => 'Guest Count', 'value' => $guestCount, 'icon' => 'fa-users', 'tone' => 'amber', 'caption' => 'All guest records'],
                ['label' => 'Sales Team', 'value' => $salesCount, 'icon' => 'fa-user-tie', 'tone' => 'emerald', 'caption' => 'Representatives onboarded'],
            ],
            'highlights' => [
                ['label' => 'Checked In Guests', 'value' => $checkedInCount, 'tone' => 'emerald'],
                ['label' => 'Awaiting Check-In', 'value' => $awaitingCheckInCount, 'tone' => 'amber'],
                ['label' => 'Open Maintenance', 'value' => $openMaintenanceCount, 'tone' => 'rose'],
                ['label' => 'Arrivals Today', 'value' => $todayArrivalsCount, 'tone' => 'sky'],
            ],
            'quick_links' => [
                ['label' => 'Properties', 'route' => route('properties.index'), 'icon' => 'fa-building'],
                ['label' => 'Watchmen', 'route' => route('watchmen.index'), 'icon' => 'fa-user-shield'],
                ['label' => 'Guests', 'route' => route('guest.index'), 'icon' => 'fa-users'],
                ['label' => 'Sales Team', 'route' => route('sales.index'), 'icon' => 'fa-user-tie'],
            ],
            'side_title' => 'Operations Snapshot',
            'side_text' => 'Use this board to spot staffing load, guest occupancy, and service pressure before it turns into friction.',
        ];

        $recentGuests = Guest::with('property')->latest()->take(6)->get();

        return view('admin.dashboard', compact('dashboard', 'recentGuests'))
            ->with('recentIssues', collect())
            ->with('propertyGuests', collect());
    }

    protected function watchmenDashboard()
    {
        $watchmen = Auth::guard('watchmen')->user();
        $propertyName = $watchmen->property?->name ?? 'Assigned Property';

        $guestCount = Guest::where('property_id', $watchmen->property_id)->count();
        $checkedInCount = Guest::where('property_id', $watchmen->property_id)
            ->where('is_checked_in', true)
            ->count();
        $todayArrivalsCount = Guest::where('property_id', $watchmen->property_id)
            ->whereDate('check_in_date', today())
            ->count();
        $todayCheckOutCount = Guest::where('property_id', $watchmen->property_id)
            ->whereDate('check_out_date', today())
            ->count();
        $openIssueCount = MaintenanceIssue::where('watchmen_id', $watchmen->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();
        $resolvedIssueCount = MaintenanceIssue::where('watchmen_id', $watchmen->id)
            ->where('status', 'resolved')
            ->count();

        $dashboard = [
            'role' => 'watchmen',
            'theme' => 'dashboard-theme--watchmen',
            'page_title' => 'Dashboard',
            'hero_badge' => 'Watchmen workspace',
            'hero_title' => 'Property Pulse',
            'hero_text' => 'Stay ahead of guest movement and maintenance follow-ups for your assigned property without losing sight of what needs attention next.',
            'home_url' => route('watchmen.dashboard'),
            'property_name' => $propertyName,
            'stats' => [
                ['label' => 'Guests at Property', 'value' => $guestCount, 'icon' => 'fa-bed', 'tone' => 'sky', 'caption' => $propertyName],
                ['label' => 'Checked In', 'value' => $checkedInCount, 'icon' => 'fa-user-check', 'tone' => 'emerald', 'caption' => 'Currently staying'],
                ['label' => 'Arrivals Today', 'value' => $todayArrivalsCount, 'icon' => 'fa-calendar-day', 'tone' => 'amber', 'caption' => 'Expected today'],
                ['label' => 'Open Issues', 'value' => $openIssueCount, 'icon' => 'fa-screwdriver-wrench', 'tone' => 'rose', 'caption' => 'Pending or in progress'],
            ],
            'highlights' => [
                ['label' => 'Assigned Property', 'value' => $propertyName, 'tone' => 'sky'],
                ['label' => 'Check-Outs Today', 'value' => $todayCheckOutCount, 'tone' => 'amber'],
                ['label' => 'Resolved Issues', 'value' => $resolvedIssueCount, 'tone' => 'emerald'],
            ],
            'quick_links' => [
                ['label' => 'Guests', 'route' => route('watchmen.guest.index'), 'icon' => 'fa-users'],
                ['label' => 'Maintenance Issue', 'route' => route('maintenance-issue.index'), 'icon' => 'fa-screwdriver-wrench'],
                ['label' => 'Profile', 'route' => route('watchmen.profile'), 'icon' => 'fa-user-gear'],
            ],
            'side_title' => 'Property Focus',
            'side_text' => 'Keep arrivals smooth, departures timely, and reported issues moving toward resolution.',
        ];

        $recentIssues = MaintenanceIssue::with('property')
            ->where('watchmen_id', $watchmen->id)
            ->latest()
            ->take(5)
            ->get();

        $propertyGuests = Guest::with('property')
            ->where('property_id', $watchmen->property_id)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('dashboard', 'recentIssues', 'propertyGuests'))
            ->with('recentGuests', collect());
    }

    protected function salesDashboard()
    {
        $guestCount = Guest::count();
        $checkedInCount = Guest::where('is_checked_in', true)->count();
        $todayArrivalsCount = Guest::whereDate('check_in_date', today())->count();
        $todayCheckOutCount = Guest::whereDate('check_out_date', today())->count();
        $reviewCount = Guest::where('has_review', true)->count();
        $awaitingCheckInCount = Guest::where('is_checked_in', false)->count();

        $dashboard = [
            'role' => 'sales',
            'theme' => 'dashboard-theme--sales',
            'page_title' => 'Dashboard',
            'hero_badge' => 'Sales representative overview',
            'hero_title' => 'Guest Experience Desk',
            'hero_text' => 'Follow arrivals, departures, and guest readiness with a cleaner dashboard tailored to sales-side coordination and support.',
            'home_url' => route('sales.dashboard'),
            'stats' => [
                ['label' => 'Guest Count', 'value' => $guestCount, 'icon' => 'fa-users', 'tone' => 'sky', 'caption' => 'All guest records'],
                ['label' => 'Checked In', 'value' => $checkedInCount, 'icon' => 'fa-user-check', 'tone' => 'emerald', 'caption' => 'Already staying'],
                ['label' => 'Arrivals Today', 'value' => $todayArrivalsCount, 'icon' => 'fa-calendar-day', 'tone' => 'amber', 'caption' => 'Expected check-ins'],
                ['label' => 'Departures Today', 'value' => $todayCheckOutCount, 'icon' => 'fa-door-open', 'tone' => 'rose', 'caption' => 'Expected check-outs'],
            ],
            'highlights' => [
                ['label' => 'Awaiting Check-In', 'value' => $awaitingCheckInCount, 'tone' => 'amber'],
                ['label' => 'Reviews Captured', 'value' => $reviewCount, 'tone' => 'sky'],
                ['label' => 'Checked In Guests', 'value' => $checkedInCount, 'tone' => 'emerald'],
            ],
            'quick_links' => [
                ['label' => 'Guests', 'route' => route('sales.guest.index'), 'icon' => 'fa-users'],
                ['label' => 'Profile', 'route' => route('sales.profile'), 'icon' => 'fa-user-gear'],
            ],
            'side_title' => 'Guest Desk Snapshot',
            'side_text' => 'This view helps you prioritize incoming guests, active stays, and today’s checkout rhythm with less clutter.',
        ];

        $recentGuests = Guest::with('property')->latest()->take(6)->get();

        return view('admin.dashboard', compact('dashboard', 'recentGuests'))
            ->with('recentIssues', collect())
            ->with('propertyGuests', collect());
    }
}
