<x-layouts.app title="Katalog Produk - IndriHub">

    <div class="max-w-full mx-auto pb-6 flex flex-col">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-layout-grid-core-regular text-blue-500"></i>
                    Katalog Produk
                </h1>
                <p class="text-sm text-slate-500">Lihat dan cari katalog produk secara visual.</p>
            </div>
            @can('export-product-catalog')
                <div>
                    <a href="{{ route('product-catalog.pdf', request()->query()) }}" target="_blank"
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out">
                        <i class="mgc mgc-pdf-core-regular text-lg"></i>
                        Cetak Katalog
                    </a>
                </div>
            @endcan
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 mb-4">
            <form action="{{ route('product-catalog.index') }}" method="GET"
                class="w-full flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="mgc mgc-search-core-regular text-slate-400 text-lg"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full pl-10 pr-3 py-2 border border-slate-200 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500"
                        placeholder="Cari nama atau kode produk...">
                </div>

                <!-- Category -->
                <div class="relative w-full sm:w-64 shrink-0">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="mgc mgc-folder-core-regular text-slate-400 text-lg"></i>
                    </div>
                    <select name="category" onchange="this.form.submit()"
                        class="appearance-none block w-full pl-10 pr-10 py-2 border border-slate-200 rounded-lg text-sm text-slate-700 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i class="mgc mgc-down-core-regular text-slate-400"></i>
                    </div>
                </div>

                <!-- Reset -->
                @if (request('search') || request('category'))
                    <a href="{{ route('product-catalog.index') }}"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                        <i class="mgc mgc-close-core-regular"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Alert Info -->
        <div class="mb-6 bg-blue-50/50 border border-blue-100 rounded-xl p-4 flex items-start gap-3 shadow-sm">
            <div class="mt-0.5 text-blue-600">
                <i class="mgc mgc-information-core-regular text-xl"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-800 mb-0.5">Informasi Harga</h4>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Seluruh harga yang tercantum pada katalog ini merupakan <strong>Harga Offline</strong>.
                </p>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 md:gap-6 mb-6">
            @forelse($products as $product)
                <div
                    class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-lg hover:border-blue-200 hover:-translate-y-1 transition-all duration-300 group flex flex-col">
                    <!-- Image -->
                    <div
                        class="aspect-square bg-slate-50 relative overflow-hidden flex items-center justify-center border-b border-slate-100">
                        @if ($product->product_image_url)
                            <img src="{{ $product->product_image_url }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div
                                class="flex flex-col items-center justify-center text-slate-300 group-hover:scale-105 transition-transform duration-500">
                                <i class="mgc mgc-pic-core-regular text-4xl mb-2"></i>
                                <span class="text-[10px] uppercase font-bold tracking-wider">No Image</span>
                            </div>
                        @endif

                        <!-- Dark Overlay Layer -->
                        <div
                            class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-colors duration-500 pointer-events-none z-0">
                        </div>

                        <!-- Product Code Badge -->
                        <div class="absolute top-3 right-3">
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold bg-white/95 text-slate-700 shadow-sm backdrop-blur-sm border border-white/40">
                                {{ $product->code }}
                            </span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-4 sm:p-5 flex flex-col flex-1">
                        <div class="mb-2">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold text-blue-600 bg-blue-50 border border-blue-100">
                                {{ $product->category ? $product->category->name : 'Tanpa Kategori' }}
                            </span>
                        </div>

                        <h3 class="font-bold text-slate-800 text-sm mb-3 line-clamp-2 leading-relaxed group-hover:text-blue-600 transition-colors"
                            title="{{ $product->name }}">
                            {{ $product->name }}
                        </h3>

                        <div class="mt-auto flex flex-col">
                            <!-- Harga -->
                            <div class="flex flex-col mb-3">
                                <span
                                    class="text-[10px] text-slate-400 font-medium uppercase tracking-widest mb-0.5">Harga</span>
                                <span class="font-black text-blue-600 text-lg tracking-tight">
                                    {{ $product->offline_price ? $product->formatted_offline_price : '-' }}
                                </span>
                            </div>

                            <!-- Stock -->
                            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                <div
                                    class="flex items-center gap-1.5 text-xs font-semibold {{ $product->stock_qty > 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                                    @if ($product->stock_qty > 0)
                                        <div
                                            class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_4px_rgba(16,185,129,0.5)]">
                                        </div>
                                        Sisa {{ $product->stock_qty }} {{ $product->unit }}
                                    @else
                                        <div
                                            class="w-1.5 h-1.5 rounded-full bg-rose-500 shadow-[0_0_4px_rgba(244,63,94,0.5)]">
                                        </div>
                                        Stok Habis
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full bg-white rounded-2xl border border-slate-100 shadow-sm p-12 text-center flex flex-col items-center justify-center">
                    <div
                        class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center text-slate-400 mb-4">
                        <i class="mgc mgc-ghost-core-regular text-3xl"></i>
                    </div>
                    <h3 class="text-slate-800 font-bold mb-1">Tidak ada produk</h3>
                    <p class="text-slate-500 text-sm max-w-sm mx-auto">Tidak ada produk yang cocok dengan pencarian atau
                        filter Anda. Silakan coba kata kunci lain.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination & Stats -->
        <div
            class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 mb-4 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-sm text-slate-500 order-2 md:order-1 text-center md:text-left shrink-0">
                Menampilkan <span class="font-bold text-slate-700">{{ $products->firstItem() ?? 0 }}</span> - <span
                    class="font-bold text-slate-700">{{ $products->lastItem() ?? 0 }}</span> dari total <span
                    class="font-bold text-slate-700">{{ $products->total() }}</span> produk
            </div>

            @if ($products->hasPages())
                <div class="order-1 md:order-2 w-full md:w-auto flex justify-center md:justify-end">
                    {{ $products->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
