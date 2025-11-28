{{-- filepath: resources/views/layouts/partials/sidebar.blade.php --}}
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <x-application-logo class="w-10 h-10 fill-current text-gray-500" />
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">{{ config('app.name') }}</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons mdi mdi-view-dashboard-outline"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>
        {{-- Master --}}
        <li class="menu-header small text-uppercase"><span class="menu-header-text">Master</span></li>

        {{-- Bank --}}
        <li class="menu-item {{ request()->routeIs('banks.*') ? 'active' : '' }}">
            <a href="{{ route('banks.index') }}" class="menu-link ">
                <i class="menu-icon tf-icons mdi mdi-bank-outline"></i>
                <div data-i18n="Banks">Bank</div>
            </a>
        </li>
        {{-- /Bank --}}

        {{-- Group --}}
        <li class="menu-item {{ request()->routeIs('groups.*') ? 'active' : '' }}">
            @if (Route::has('groups.index'))
            <a href="{{ route('groups.index') }}" class="menu-link ">
                <i class="menu-icon tf-icons mdi mdi-account-group-outline"></i>
                <div data-i18n="Groups">Group</div>
            </a>
            @endif
        </li>
        {{-- /Group --}}


        {{-- Group --}}
        <li class="menu-item {{ request()->routeIs('groups.*') ? 'active' : '' }}">
            @if (Route::has('groups.index'))
            <a href="{{ route('groups.index') }}" class="menu-link ">
                <i class="menu-icon tf-icons mdi mdi-account-group-outline"></i>
                <div data-i18n="Groups">Group</div>
            </a>
            @endif
        </li>
        {{-- /Group --}}


         {{-- Bank --}}
        <li class="menu-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <a href="{{ route('clients.index') }}" class="menu-link ">
                <i class="menu-icon tf-icons mdi mdi-account-multiple"></i>
                <div data-i18n="Client">Client</div>
            </a>
        </li>
        {{-- /Bank --}}

    </ul>
</aside>
