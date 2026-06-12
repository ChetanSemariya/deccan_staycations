@extends('admin.layouts.master')

@section('content')
<div class="content-wrapper role-dashboard {{ $dashboard['theme'] }}">
    <div class="content-header">
        <div class="container-fluid">
            @if(Session::has('error_message'))
                <div class="alert alert-danger alert-dismissible fade show dashboard-alert" role="alert">
                    <strong>Error:</strong> {{ Session::get('error_message') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="dashboard-hero">
                <div class="dashboard-hero__content">
                    <span class="dashboard-hero__badge">{{ $dashboard['hero_badge'] }}</span>
                    <h1>{{ $dashboard['hero_title'] }}</h1>
                    <p>{{ $dashboard['hero_text'] }}</p>

                    @if(!empty($dashboard['property_name']))
                        <div class="dashboard-hero__property">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>{{ $dashboard['property_name'] }}</span>
                        </div>
                    @endif
                </div>

                <div class="dashboard-hero__highlights">
                    @foreach($dashboard['highlights'] as $highlight)
                        <div class="dashboard-highlight dashboard-highlight--{{ $highlight['tone'] }}">
                            <span class="dashboard-highlight__label">{{ $highlight['label'] }}</span>
                            <strong class="dashboard-highlight__value">{{ $highlight['value'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="dashboard-heading-row">
                <div>
                    <h2>{{ $dashboard['page_title'] }}</h2>
                    <p>
                        @if($dashboard['role'] === 'admin')
                            Portfolio-wide overview for properties, guests, and staff.
                        @elseif($dashboard['role'] === 'watchmen')
                            Ground-level tracking for guests and maintenance at your property.
                        @else
                            Guest-facing overview for arrivals, departures, and active stays.
                        @endif
                    </p>
                </div>
                <ol class="breadcrumb float-sm-right dashboard-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ $dashboard['home_url'] }}">{{ trans('messages.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ trans('messages.dashboard') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="dashboard-stats-grid">
                @foreach($dashboard['stats'] as $stat)
                    <div class="dashboard-stat-card dashboard-stat-card--{{ $stat['tone'] }}">
                        <div class="dashboard-stat-card__icon">
                            <i class="fa-solid {{ $stat['icon'] }}"></i>
                        </div>
                        <div class="dashboard-stat-card__content">
                            <span class="dashboard-stat-card__label">{{ $stat['label'] }}</span>
                            <strong class="dashboard-stat-card__value">{{ $stat['value'] }}</strong>
                            <small class="dashboard-stat-card__caption">{{ $stat['caption'] }}</small>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row dashboard-layout-row">
                <div class="{{ $dashboard['role'] === 'watchmen' ? 'col-xl-7 col-lg-7' : 'col-xl-8 col-lg-7' }}">
                    <div class="dashboard-panel dashboard-panel--main">
                        @if($dashboard['role'] === 'watchmen')
                            <div class="dashboard-panel__header">
                                <div>
                                    <h3>Recent Maintenance Issues</h3>
                                    <p>Latest updates reported by you for this property.</p>
                                </div>
                            </div>

                            <div class="dashboard-issue-list">
                                @forelse($recentIssues as $issue)
                                    <div class="dashboard-issue-item">
                                        <div class="dashboard-issue-item__icon">
                                            <i class="fa-solid fa-screwdriver-wrench"></i>
                                        </div>
                                        <div class="dashboard-issue-item__content">
                                            <div class="dashboard-issue-item__top">
                                                <h4>{{ $issue->title ?: 'Maintenance Issue' }}</h4>
                                                <span class="status-badge status-badge--{{ str_replace('_', '-', $issue->status) }}">
                                                    {{ ucwords(str_replace('_', ' ', $issue->status)) }}
                                                </span>
                                            </div>
                                            <p>{{ $issue->description ?: 'No description added yet.' }}</p>
                                            <div class="dashboard-issue-item__meta">
                                                <span>
                                                    <i class="fa-solid fa-building"></i>
                                                    {{ $issue->property?->name ?? '-' }}
                                                </span>
                                                <span class="priority-badge priority-badge--{{ $issue->priority }}">
                                                    {{ ucfirst($issue->priority) }} Priority
                                                </span>
                                                <span>
                                                    <i class="fa-regular fa-calendar"></i>
                                                    {{ $issue->reported_at ? $issue->reported_at->format('d M Y') : '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="dashboard-empty-state">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <p>No maintenance issues reported yet.</p>
                                    </div>
                                @endforelse
                            </div>
                        @else
                            <div class="dashboard-panel__header">
                                <div>
                                    <h3>{{ $dashboard['role'] === 'admin' ? 'Latest Guest Activity' : 'Recent Guest Movement' }}</h3>
                                    <p>
                                        {{ $dashboard['role'] === 'admin'
                                            ? 'Newest guest records across all properties.'
                                            : 'Track the latest arrivals and departures at a glance.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table dashboard-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Guest</th>
                                            <th>Property</th>
                                            <th>Check In</th>
                                            <th>Check Out</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentGuests as $guest)
                                            <tr>
                                                <td>
                                                    <div class="dashboard-table__primary">{{ $guest->name ?? '-' }}</div>
                                                    <div class="dashboard-table__secondary">{{ $guest->email ?? $guest->phone_number ?? '-' }}</div>
                                                </td>
                                                <td>{{ $guest->property?->name ?? '-' }}</td>
                                                <td>{{ $guest->check_in_date ? $guest->check_in_date->format('d M Y') : '-' }}</td>
                                                <td>{{ $guest->check_out_date ? $guest->check_out_date->format('d M Y') : '-' }}</td>
                                                <td>
                                                    <span class="status-badge {{ $guest->is_checked_in ? 'status-badge--resolved' : 'status-badge--pending' }}">
                                                        {{ $guest->is_checked_in ? 'Checked In' : 'Awaiting' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">No guest activity available yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="{{ $dashboard['role'] === 'watchmen' ? 'col-xl-5 col-lg-5' : 'col-xl-4 col-lg-5' }}">
                    <div class="dashboard-panel dashboard-panel--side">
                        <div class="dashboard-panel__header">
                            <div>
                                <h3>{{ $dashboard['side_title'] }}</h3>
                                <p>{{ $dashboard['side_text'] }}</p>
                            </div>
                        </div>

                        <div class="dashboard-quick-links">
                            @foreach($dashboard['quick_links'] as $link)
                                <a href="{{ $link['route'] }}" class="dashboard-quick-link">
                                    <span class="dashboard-quick-link__icon">
                                        <i class="fa-solid {{ $link['icon'] }}"></i>
                                    </span>
                                    <span>{{ $link['label'] }}</span>
                                </a>
                            @endforeach
                        </div>

                        <div class="dashboard-focus-list">
                            @foreach($dashboard['highlights'] as $highlight)
                                <div class="dashboard-focus-list__item">
                                    <span>{{ $highlight['label'] }}</span>
                                    <strong>{{ $highlight['value'] }}</strong>
                                </div>
                            @endforeach
                        </div>

                        @if($dashboard['role'] === 'watchmen')
                            <div class="dashboard-mini-list">
                                <div class="dashboard-mini-list__header">
                                    <h4>Recent Guests</h4>
                                    <p>Latest guest entries for your property.</p>
                                </div>
                                @forelse($propertyGuests as $guest)
                                    <div class="dashboard-mini-list__item">
                                        <div>
                                            <strong>{{ $guest->name ?? '-' }}</strong>
                                            <span>{{ $guest->check_in_date ? $guest->check_in_date->format('d M Y') : '-' }}</span>
                                        </div>
                                        <span class="status-badge {{ $guest->is_checked_in ? 'status-badge--resolved' : 'status-badge--pending' }}">
                                            {{ $guest->is_checked_in ? 'Checked In' : 'Awaiting' }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="dashboard-empty-state dashboard-empty-state--compact">
                                        <i class="fa-solid fa-bed"></i>
                                        <p>No guest records for this property yet.</p>
                                    </div>
                                @endforelse
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('script')
<script>
    $(document).ready(function () {
        $('.dashboard-alert').fadeOut(4000);
    });
</script>
@endpush
