@props(['hideSidebar' => false])

<header
    class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-6 z-30 sticky top-0 gap-3 sm:gap-6">
    <!-- Mobile Hamburger Menu (Hidden if no sidebar) -->
    @if(!$hideSidebar)
    <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button"
        class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
        <span class="sr-only">Open sidebar</span>
        <i class="mgc mgc-menu-core-regular text-2xl"></i>
    </button>
    @endif

    <!-- Search Bar / Logo -->
    <div class="flex-1 max-w-xl {{ $hideSidebar ? '' : 'hidden md:block' }}">
        @if($hideSidebar)
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('assets/images/indrihub_logo.svg') }}" alt="IndriHub Logo" class="w-8 h-8">
                <span class="text-lg font-bold text-slate-800">IndriHub</span>
            </a>
        @else
            <div class="relative w-full" id="global-search-container">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <i id="global-search-icon" class="mgc mgc-search-core-regular text-gray-400 text-lg"></i>
                    <i id="global-search-spinner" class="mgc mgc-loading-3-line text-blue-500 text-lg animate-spin hidden"></i>
                </div>
                <input type="text"
                    id="global-search-input"
                    autocomplete="off"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-full focus:ring-blue-500 focus:border-blue-500 block w-full pl-11 py-2 pr-3 sm:py-2.5 sm:pr-4 transition-colors duration-150"
                    placeholder="Cari Menu, Produk, Konsumen... (Cmd+K)">
                
                <!-- Dropdown Results -->
                <div id="global-search-results" class="absolute w-full mt-2 bg-white rounded-xl shadow-lg border border-gray-100 hidden z-50 max-h-[70vh] overflow-y-auto">
                    <!-- Results will be injected here via JS -->
                </div>
            </div>
        @endif
    </div>

    <!-- Right Side Actions -->
    <div class="flex items-center gap-2 sm:gap-4">
        <!-- Notifications -->
        {{-- <button type="button"
            class="relative inline-flex items-center p-2.5 text-sm font-medium text-center text-gray-500 rounded-lg hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 transition-colors">
            <i class="mgc mgc-notification-core-regular text-xl"></i>
            <span class="sr-only">Notifications</span>
            <div
                class="absolute inline-flex items-center justify-center w-3 h-3 text-xs font-bold text-white bg-red-500 border-2 border-white rounded-full top-2 right-2">
            </div>
        </button> --}}

        {{-- <div class="h-8 w-px bg-gray-200"></div> --}}

        <!-- User Dropdown Menu -->
        <button id="user-menu-button" data-dropdown-toggle="user-dropdown" data-dropdown-placement="bottom-end"
            class="flex items-center gap-2 focus:ring-4 focus:ring-gray-100 rounded-full md:me-0 p-1 transition-colors"
            type="button">
            <div
                class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}
            </div>
            <span class="text-sm font-medium text-gray-700 hidden sm:block">{{ auth()->user()->name }}</span>
            <i class="mgc mgc-down-core-regular text-gray-400 text-sm hidden sm:block"></i>
        </button>

        <!-- Dropdown menu -->
        <div id="user-dropdown" class="z-50 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44">
            <div class="px-4 py-3 text-sm text-gray-900">
                <div class="font-medium truncate">{{ auth()->user()->email }}</div>
            </div>
            <ul class="py-2 text-sm text-gray-700" aria-labelledby="user-menu-button">
                <li>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100 flex items-center gap-2">
                        <i class="mgc mgc-user-3-core-regular text-lg"></i>
                        Profil Saya
                    </a>
                </li>
            </ul>
            <div class="py-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2">
                        <i class="mgc mgc-exit-core-regular text-lg"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

@if(!$hideSidebar)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('global-search-input');
        const resultsContainer = document.getElementById('global-search-results');
        const icon = document.getElementById('global-search-icon');
        const spinner = document.getElementById('global-search-spinner');
        const searchContainer = document.getElementById('global-search-container');
        
        let debounceTimer;
        let selectedIndex = -1;
        let resultItems = [];

        // Cmd+K or Ctrl+K shortcut
        document.addEventListener('keydown', function(e) {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                input.focus();
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchContainer.contains(e.target)) {
                closeDropdown();
            }
        });

        input.addEventListener('focus', function() {
            if (input.value.trim().length > 0 && resultsContainer.innerHTML !== '') {
                resultsContainer.classList.remove('hidden');
            }
        });

        input.addEventListener('keydown', function(e) {
            if (resultsContainer.classList.contains('hidden') || resultItems.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % resultItems.length;
                updateSelection();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + resultItems.length) % resultItems.length;
                updateSelection();
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if (selectedIndex >= 0 && resultItems[selectedIndex]) {
                    window.location.href = resultItems[selectedIndex].href;
                }
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });

        input.addEventListener('input', function() {
            const query = input.value.trim();
            clearTimeout(debounceTimer);
            
            if (query.length === 0) {
                closeDropdown();
                return;
            }

            // Show spinner
            icon.classList.add('hidden');
            spinner.classList.remove('hidden');

            debounceTimer = setTimeout(() => {
                fetch(`/search/global?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        renderResults(data);
                    })
                    .catch(err => {
                        console.error('Search error:', err);
                    })
                    .finally(() => {
                        // Hide spinner
                        spinner.classList.add('hidden');
                        icon.classList.remove('hidden');
                    });
            }, 300);
        });

        function renderResults(data) {
            resultsContainer.innerHTML = '';
            selectedIndex = -1;
            resultItems = [];

            if (data.length === 0) {
                resultsContainer.innerHTML = `<div class="px-4 py-6 text-sm text-center text-gray-500">Tidak ada hasil ditemukan.</div>`;
                resultsContainer.classList.remove('hidden');
                return;
            }

            let html = '';
            data.forEach(group => {
                html += `
                    <div class="px-3 py-2">
                        <div class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1 px-2">${group.group}</div>
                        <ul class="space-y-1">
                `;
                
                group.items.forEach(item => {
                    html += `
                        <li>
                            <a href="${item.url}" class="search-item flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-colors cursor-pointer text-gray-700">
                                <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center shrink-0">
                                    <i class="mgc ${item.icon} text-gray-500"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium truncate">${item.title}</div>
                                    <div class="text-xs text-gray-500 truncate">${item.subtitle}</div>
                                </div>
                            </a>
                        </li>
                    `;
                });
                
                html += `
                        </ul>
                    </div>
                `;
            });

            resultsContainer.innerHTML = html;
            resultItems = resultsContainer.querySelectorAll('.search-item');
            resultsContainer.classList.remove('hidden');
        }

        function updateSelection() {
            resultItems.forEach((item, index) => {
                if (index === selectedIndex) {
                    item.classList.add('bg-blue-50', 'text-blue-600');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('bg-blue-50', 'text-blue-600');
                }
            });
        }

        function closeDropdown() {
            resultsContainer.classList.add('hidden');
            selectedIndex = -1;
        }
    });
</script>
@endif
