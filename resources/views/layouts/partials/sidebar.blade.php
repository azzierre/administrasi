<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <x-application-logo class="w-10 h-10" />
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">
                {{ config('app.name') }}
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <x-sidebar.header title="Main Menu" />
        <x-sidebar.item route="dashboard" label="Dashboard" icon="mdi-view-dashboard" />

        <x-sidebar.header title="Master Data" />
        <x-sidebar.item route="banks.*" label="Bank" icon="mdi-bank" />
        <x-sidebar.item route="groups.*" label="Group" icon="mdi-account-group" />
        <x-sidebar.item route="clients.*" label="Client" icon="mdi-account-multiple" />
        <x-sidebar.item route="companies.*" label="Company" icon="mdi-office-building" />
        <x-sidebar.item route="blogs.*" label="Blog" icon="mdi-book-open-page-variant" />
        <x-sidebar.item route="positions.*" label="Position" icon="mdi-briefcase" />
        <x-sidebar.item route="employees.*" label="Employee" icon="mdi-account-tie" />
        <x-sidebar.item route="items.*" label="Item" icon="mdi-invoice-list" />
        <x-sidebar.item route="expenses.*" label="Expense" icon="mdi-account-cash" />

        <x-sidebar.header title="Configuration" />
        <x-sidebar.item route="users.*" label="User" icon="mdi-account" />
        <x-sidebar.item route="roles.*" label="Role & Access" icon="mdi-account-key" />

        <x-sidebar.submenu title="Settings" icon="mdi-cog" :routes="[
            ['route' => 'profile.edit', 'label' => 'Profil Saya'],
        ]" />

    </ul>
</aside>
