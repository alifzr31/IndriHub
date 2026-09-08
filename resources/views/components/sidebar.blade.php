<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen bg-white border-r border-slate-200 flex flex-col transition-transform -translate-x-full lg:translate-x-0">
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-slate-100">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            <img src="{{ asset('assets/images/indrihub_logo.svg') }}" alt="IndriHub Logo" class="w-8 h-8">
            <span class="text-lg font-bold text-slate-800">IndriHub</span>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 flex flex-col gap-1">
        <!-- Dashboard (Active Example) -->
        @can('show-dashboard')
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="mgc mgc-dashboard-3-core-regular text-xl shrink-0"></i>
                <span class="text-sm">Dashboard</span>
            </a>
        @endcan
        <!-- Katalog Produk (Single Link) -->
        @can('show-product-catalog')
            <a href="{{ route('product-catalog.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('product-catalog.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="mgc mgc-book-2-core-regular text-xl shrink-0"></i>
                <span class="text-sm">Katalog Produk</span>
            </a>
        @endcan
        {{-- To Do --}}
        @can('show-todo')
            <li>
                <a href="{{ route('todos.index') }}"
                    class="flex items-center w-full gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('todos.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <i class="mgc mgc-task-2-core-regular text-xl shrink-0"></i>
                    <span class="flex-1 min-w-0 text-sm text-left truncate">To Do</span>
                </a>
            </li>
        @endcan

        {{-- Master Toko --}}
        @can('show-store-channel')
            <li>
                <a href="{{ route('marketplace-store-channels.index') }}"
                    class="flex items-center w-full gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('marketplace-store-channels.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <i class="mgc mgc-shop-core-regular text-xl shrink-0"></i>
                    <span class="flex-1 min-w-0 text-sm text-left truncate">Master Toko</span>
                </a>
            </li>
        @endcan

        {{-- Marketplace Mapping --}}
        @can('show-store-channel')
            <li>
                <a href="{{ route('marketplace-mappings.index') }}"
                    class="flex items-center w-full gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('marketplace-mappings.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <i class="mgc mgc-link-core-regular text-xl shrink-0"></i>
                    <span class="flex-1 min-w-0 text-sm text-left truncate">Marketplace Mapping</span>
                </a>
            </li>
        @endcan

        {{-- Event & Campaign --}}
        @can('show-campaign')
            <li>
                <a href="{{ route('campaigns.index') }}"
                    class="flex items-center w-full gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('campaigns.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <i class="mgc mgc-announcement-core-regular text-xl shrink-0"></i>
                    <span class="flex-1 min-w-0 text-sm text-left truncate">Event & Campaign</span>
                </a>
            </li>
        @endcan

        <!-- Penjualan (Expandable) -->
        @canany(['show-offline-sale', 'show-online-sale'])
            @php
                $manageSalesActived = request()->routeIs('offline-sales.*') || request()->routeIs('online-sales.*');
            @endphp

            <button type="button" aria-controls="dropdown-sales" data-collapse-toggle="dropdown-sales"
                class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ $manageSalesActived ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <i class="mgc mgc-shopping-cart-2-core-regular text-xl shrink-0"></i>
                    <span class="text-sm truncate">Penjualan</span>
                </div>
                <i
                    class="mgc mgc-down-core-regular text-lg shrink-0 transition-transform duration-200 {{ $manageSalesActived ? 'rotate-180' : '' }}"></i>
            </button>
            <ul id="dropdown-sales" class="{{ $manageSalesActived ? '' : 'hidden' }} space-y-1 py-1">
                @can('show-offline-sale')
                    <li>
                        <a href="{{ route('offline-sales.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('offline-sales.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            <span class="text-sm">Penjualan Offline</span>
                        </a>
                    </li>
                @endcan
                @can('show-online-sale')
                    <li>
                        <a href="{{ route('online-sales.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('online-sales.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            <span class="text-sm">Penjualan Online</span>
                        </a>
                    </li>
                @endcan
            </ul>
        @endcanany

        <!-- Manajemen Produk (Expandable) -->
        @canany(['show-product-category', 'show-product'])
            @php
                $manageProductActived = request()->routeIs('product-categories.*') || request()->routeIs('products.*');
            @endphp

            <button type="button" aria-controls="dropdown-products" data-collapse-toggle="dropdown-products"
                class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ $manageProductActived ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <i class="mgc mgc-box-3-core-regular text-xl shrink-0"></i>
                    <span class="text-sm truncate">Manajemen Produk</span>
                </div>
                <i
                    class="mgc mgc-down-core-regular text-lg shrink-0 transition-transform duration-200 {{ $manageProductActived ? 'rotate-180' : '' }}"></i>
            </button>
            <ul id="dropdown-products" class="{{ $manageProductActived ? '' : 'hidden' }} space-y-1 py-1">

                @can('show-product-category')
                    <li>
                        <a href="{{ route('product-categories.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('product-categories.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            <span class="text-sm">Master Kategori</span>
                        </a>
                    </li>
                @endcan
                @can('show-product')
                    <li>
                        <a href="{{ route('products.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('products.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            <span class="text-sm">Master Produk</span>
                        </a>
                    </li>
                @endcan
            </ul>
        @endcanany

        <!-- Manajemen Konsumen (Expandable) -->
        @canany(['show-customer', 'show-follow-up'])
            @php
                $manageCustomersActived = request()->routeIs('customers.*') || request()->routeIs('follow-ups.*');
            @endphp

            <button type="button" aria-controls="dropdown-customers" data-collapse-toggle="dropdown-customers"
                class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ $manageCustomersActived ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <i class="mgc mgc-group-3-core-regular text-xl shrink-0"></i>
                    <span class="text-sm truncate">Manajemen Konsumen</span>
                </div>
                <i
                    class="mgc mgc-down-core-regular text-lg shrink-0 transition-transform duration-200 {{ $manageCustomersActived ? 'rotate-180' : '' }}"></i>
            </button>
            <ul id="dropdown-customers" class="{{ $manageCustomersActived ? '' : 'hidden' }} space-y-1 py-1">
                @can('show-customer')
                    <li>
                        <a href="{{ route('customers.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('customers.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            <span class="text-sm">Master Konsumen</span>
                        </a>
                    </li>
                @endcan
                @can('show-follow-up')
                    <li>
                        <a href="{{ route('follow-ups.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('follow-ups.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            <span class="text-sm">Follow Up Konsumen</span>
                        </a>
                    </li>
                @endcan
            </ul>
        @endcanany

        <!-- Laporan Iklan (Single Link) -->
        @can('show-ads-report')
            <a href="{{ route('ads-reports.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('ads-reports.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="mgc mgc-chart-line-core-regular text-xl shrink-0"></i>
                <span class="text-sm">Laporan Iklan</span>
            </a>
        @endcan

        <!-- Laporan Sosmed (Single Link) -->
        @can('show-social-media-report')
            <a href="{{ route('social-media-reports.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('social-media-reports.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="mgc mgc-thumb-up-core-regular text-xl shrink-0"></i>
                <span class="text-sm">Laporan Sosmed</span>
            </a>
        @endcan

        <!-- Target KPI Sosmed (Single Link) -->
        @can('show-social-media-target')
            <a href="{{ route('social-media-targets.index') }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ request()->routeIs('social-media-targets.*') ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i class="mgc mgc-target-core-regular text-xl shrink-0"></i>
                <span class="text-sm">Target KPI Sosmed</span>
            </a>
        @endcan

        <!-- Manajemen Akses (Expandable) -->
        @canany(['show-user', 'show-role'])
            @php
                $manageAccessIsActived = request()->routeIs('users.*') || request()->routeIs('roles.*');
            @endphp

            <button type="button" aria-controls="dropdown-access" data-collapse-toggle="dropdown-access"
                class="flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition-all duration-150 ease-out {{ $manageAccessIsActived ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <div class="flex items-center gap-3 min-w-0">
                    <i class="mgc mgc-group-core-regular text-xl shrink-0"></i>
                    <span class="text-sm truncate">Manajemen Akses</span>
                </div>
                <i
                    class="mgc mgc-down-core-regular text-lg shrink-0 transition-transform duration-200 {{ $manageAccessIsActived ? 'rotate-180' : '' }}"></i>
            </button>
            <ul id="dropdown-access" class="{{ $manageAccessIsActived ? '' : 'hidden' }} space-y-1 py-1">
                @can('show-user')
                    <li>
                        <a href="{{ route('users.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('users.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            Master User
                        </a>
                    </li>
                @endcan
                @can('show-role')
                    <li>
                        <a href="{{ route('roles.index') }}"
                            class="flex items-center w-full px-3 py-2 text-sm transition duration-150 rounded-lg pl-11 {{ request()->routeIs('roles.*') ? 'text-blue-600 font-medium' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                            Master Role User
                        </a>
                    </li>
                @endcan
            </ul>
        @endcanany
    </nav>

</aside>
