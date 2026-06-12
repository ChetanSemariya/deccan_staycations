<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-panel"> 
    @php
        $isAdmin = Auth::guard('admin')->check();
        $isWatchmen = Auth::guard('watchmen')->check();
        $isSales = Auth::guard('sales')->check();
        $sidebarUser = Auth::guard('admin')->user() ?? Auth::guard('watchmen')->user() ?? Auth::guard('sales')->user();
        $dashboardUrl = $isAdmin ? url('admin/dashboard') : ($isWatchmen ? url('watchmen/dashboard') : url('sales/dashboard'));
        $guestRoute = $isAdmin ? route('guest.index') : ($isWatchmen ? route('watchmen.guest.index') : route('sales.guest.index'));
        $profileRoute = $isAdmin ? route('admin.profile') : ($isWatchmen ? route('watchmen.profile') : route('sales.profile'));
        $logoutRoute = $isAdmin ? route('admin.logout') : ($isWatchmen ? route('watchmen.logout') : route('sales.logout'));
        $maintenanceRoute = $isAdmin ? route('admin.maintenance-issue.index') : ($isWatchmen ? route('maintenance-issue.index') : null);
    @endphp
    <div class="d-flex">
        <a href="{{ $dashboardUrl }}" class="brand-link sidebar-panel__brand"> 
            <img src="{{ asset('assets/images/deccan_staycations_logo.png') }}"  alt="Deccan Staycations Logo" class="brand-image sidebar-panel__logo"> 
            <span class="brand-text font-weight-bold"><b></b></span>
        </a>
        {{-- <!--<a href="{{ url('admin/dashboard')}}" class="brand-link"> -->
        <!--    <img src={{ asset(Auth::guard('admin')->user()->image)}} alt="MarketMaker Logo" height="30px" style="text-center; background-color:white;"> -->
        <!--    <span class="brand-text font-weight-bold"><b></b></span> -->
        <!--</a>--> --}}
    </div>
    <div class="sidebar sidebar-panel__content">
        <div class="sidebar-panel__menu">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @if($isAdmin)
                <li class="nav-item"> 
                    <a href="{{ url('admin/dashboard')}}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}"> <i class="nav-icon fa-solid fa-gauge-high"></i>
                        <p> Dashboard </p>
                    </a>
                </li>
                @elseif($isWatchmen)
                <li class="nav-item"> 
                    <a href="{{ url('watchmen/dashboard')}}" class="nav-link {{ Request::is('watchmen/dashboard') ? 'active' : '' }}"> <i class="nav-icon fa-solid fa-gauge-high"></i>
                        <p> Dashboard </p>
                    </a>
                </li>
                @elseif($isSales)
                <li class="nav-item"> 
                    <a href="{{ url('sales/dashboard')}}" class="nav-link {{ Request::is('sales/dashboard') ? 'active' : '' }}"> <i class="nav-icon fa-solid fa-gauge-high"></i>
                        <p> Dashboard </p>
                    </a>
                </li>
                @endif
                {{--<li class="nav-item {{ Request::is('admin/user') && request()->has('type') ? 'menu-open' : '' }}"> 
                    <a href="#" class="nav-link {{ Request::is('admin/user') && request()->has('type') ? 'active' : '' }}"> <i class="fa-solid fa-users"></i>
                        &nbsp;<p> Users <i class="fas fa-angle-left right"></i> </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"> 
                            <a href="{{ route('user.index', ['type' => 'professional'])}}" class="nav-link {{ request('type') == 'professional' && Request::is('admin/user') ? 'active' : '' }}"> <i class="far fa-circle nav-icon"></i>
                                <p> Professionals </p>
                            </a>
                        </li>
                    </ul>
                </li>--}}
                
                @if($isAdmin)
                <li class="nav-item"> 
                    <a href="{{ route('properties.index')}}" class="nav-link {{ Request::is('admin/properties') || Request::is('admin/properties/*') ? 'active' : '' }}"> <i class="nav-icon fa-solid fa-building"></i>
                        <p> My Properties </p>
                    </a>
                </li>
                <li class="nav-item"> 
                    <a href="{{ route('watchmen.index')}}" class="nav-link {{ Request::is('admin/watchmen') || Request::is('admin/watchmen/*') ? 'active' : '' }}"> <i class="nav-icon fa-solid fa-user-shield"></i>
                        <p> Watchmens </p>
                    </a>
                </li>
                <li class="nav-item"> 
                    <a href="{{ route('sales.index')}}" class="nav-link {{ Request::is('admin/sales') ||  Request::is('admin/sales/*') ?  'active' : '' }}"> <i class="nav-icon fa-solid fa-user-tie"></i>
                        <p> Sales Representative </p>
                    </a>
                </li>
                @endif
                <li class="nav-item"> 
                    <a href="{{ $guestRoute }}" class="nav-link {{ Request::is('admin/guest') || Request::is('admin/guest/*') || Request::is('watchmen/guest') || Request::is('sales/guest') ? 'active' : '' }}"> <i class="nav-icon fa-solid fa-users"></i>
                        <p> Guests </p>
                    </a>
                </li>
                @if($isAdmin || $isWatchmen)
                <li class="nav-item"> 
                    <a href="{{ $maintenanceRoute }}" class="nav-link {{ Request::is('admin/maintenance-issue') || Request::is('watchmen/maintenance-issue') || Request::is('watchmen/maintenance-issue/*') ? 'active' : ''}}"> <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
                        <p> Maintenance Issue </p>
                    </a> 
                </li>
                @endif
                <li class="nav-item"> 
                    <a href="{{ $profileRoute }}" class="nav-link {{ Request::is('admin/profile') || Request::is('watchmen/profile') || Request::is('sales/profile') ? 'active' : ''}}"> <i class="nav-icon fa-solid fa-user-gear"></i>
                        <p> Profile </p>
                    </a> 
                </li>
                @if($isAdmin)
                <li class="nav-item"> 
                    <a href="{{route('admin.change-password')}}" class="nav-link {{ Request::is('admin/change-password') ? 'active' : ''}}"> <i class="nav-icon fa-solid fa-key"></i>
                        <p> Change Password </p>
                    </a> 
                </li>
                @endif
            </ul>
        </nav>
        </div>
        <div class="sidebar-panel__footer">
            <a href="{{ $logoutRoute }}" class="nav-link confirm-logout"><i class="nav-icon fa-solid fa-arrow-right-from-bracket"></i>
                <p> Logout </p>
            </a>
        </div>
    </div>
</aside>
@push('script')
 <script>
     var logoutMessage = @json(__('messages.logout_confirm'));
     
     $(document).ready(function(){
        $('.confirm-logout').click(function(event){
            event.preventDefault();
            var logoutUrl = $(this).attr('href');
            
            if(confirm(logoutMessage)){
                window.location.href = logoutUrl;
            }
        });
    });
 </script>
  @endpush
