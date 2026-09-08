<x-layouts.app title="Detail Pesanan {{ $onlineSale->order_number }} - IndriHub">

    <div x-data class="max-w-5xl mx-auto pb-6 flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('online-sales.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1 mb-2 transition-colors">
                    <i class="mgc mgc-arrow-left-core-regular text-base"></i> Kembali ke Daftar
                </a>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-shopping-bag-3-core-regular text-blue-600"></i>
                    Detail Pesanan #{{ $onlineSale->order_number }}
                </h1>
                <p class="text-sm text-slate-500">Rincian transaksi penjualan online dari marketplace.</p>
            </div>
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold border bg-{{ $onlineSale->status->color() }}-50 text-{{ $onlineSale->status->color() }}-700 border-{{ $onlineSale->status->color() }}-200">
                    <i class="mgc {{ $onlineSale->status->icon() }} text-lg"></i>
                    {{ $onlineSale->status->label() }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informasi Pesanan -->
            <div class="lg:col-span-1 flex flex-col gap-6">
                <!-- Card Info -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-document-2-core-regular text-slate-500"></i>
                            Informasi Pesanan
                        </h2>
                    </div>
                    <div class="p-5 flex flex-col gap-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">Channel
                                Toko</p>
                            <div class="flex items-center gap-2">
                                <i class="mgc mgc-store-2-core-regular text-slate-400"></i>
                                <span class="font-medium text-slate-700">
                                    {{ $onlineSale->marketplaceStoreChannel ? $onlineSale->marketplaceStoreChannel->store_name . ' ' . $onlineSale->marketplaceStoreChannel->marketplace_name : '-' }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">Waktu
                                Pembayaran</p>
                            <span class="text-sm font-medium text-slate-700">
                                {{ $onlineSale->payment_time ? $onlineSale->payment_time->format('d F Y, H:i') : '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card Pengiriman -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-truck-core-regular text-slate-500"></i>
                            Pengiriman
                        </h2>
                    </div>
                    <div class="p-5 flex flex-col gap-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">Jasa Kirim
                            </p>
                            <span
                                class="text-sm font-medium text-slate-700">{{ $onlineSale->shipping_provider ?: '-' }}</span>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">No. Resi
                            </p>
                            @if ($onlineSale->receipt_number)
                                <div class="flex items-center gap-2">
                                    <span
                                        class="font-mono text-sm font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded border border-blue-100">{{ $onlineSale->receipt_number }}</span>
                                </div>
                            @else
                                <span class="text-slate-400 text-sm italic">-</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Grand Total -->
                <div class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden text-white relative hidden">
                    <div class="absolute -right-6 -top-6 opacity-10">
                        <i class="mgc mgc-wallet-3-core-regular text-9xl"></i>
                    </div>
                    <div class="p-6 relative z-10">
                        <p class="text-slate-300 text-sm font-medium mb-1">Total Pembayaran</p>
                        <h2 class="text-3xl font-bold tracking-tight">Rp
                            {{ number_format($onlineSale->total_amount, 0, ',', '.') }}</h2>
                    </div>
                </div>
            </div>

            <!-- Detail Item Pesanan -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-shopping-bag-3-core-regular text-slate-500"></i>
                            Rincian Item
                        </h2>
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                            {{ $onlineSale->items->sum('qty') - $onlineSale->items->sum('cancelled_qty') - $onlineSale->items->sum('returned_qty') }}
                            Barang Aktif
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm whitespace-nowrap text-slate-600">
                            <thead
                                class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                                <tr>
                                    <th class="px-5 py-3 w-12 text-center">No</th>
                                    <th class="px-5 py-3">Item & Mapping</th>
                                    <th class="px-5 py-3 text-right">Harga Satuan</th>
                                    <th class="px-5 py-3 text-center">Qty</th>
                                    <th class="px-5 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($onlineSale->items as $index => $item)
                                    @php
                                        $activeQty = $item->qty - $item->cancelled_qty - $item->returned_qty;
                                        $isFullyCancelled = $activeQty === 0;
                                    @endphp
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-5 py-4 text-center font-medium">{{ $index + 1 }}</td>
                                        <td class="px-5 py-4">
                                            <div class="flex flex-col gap-1.5">
                                                <!-- Nama di Marketplace -->
                                                <div>
                                                    <p
                                                        class="font-medium text-slate-800 line-clamp-2 max-w-sm whitespace-normal">
                                                        {{ $item->mp_product_name }}</p>
                                                    @if ($item->mp_variation_name)
                                                        <span
                                                            class="text-xs bg-slate-100 text-slate-600 px-1.5 py-0.5 mt-1 inline-block rounded">{{ $item->mp_variation_name }}</span>
                                                    @endif
                                                </div>

                                                <!-- Referensi SKU -->
                                                <div class="mt-1">
                                                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                                        <span>SKU MP:</span>
                                                        <span
                                                            class="font-mono text-slate-600">{{ $item->sku_ref ?: '-' }}</span>
                                                    </div>
                                                </div>

                                                @if ($item->cancelled_qty > 0)
                                                    <div x-data="{ editing: false, reason: {{ json_encode($item->cancel_reason ?? '') }} }"
                                                        class="mt-2 p-2.5 bg-orange-50/40 border-l-4 border-orange-400 rounded-r-md flex items-start gap-2.5 shadow-sm transition-all duration-200 hover:bg-orange-50/60">
                                                        <i
                                                            class="mgc mgc-warning-fill text-orange-500 mt-0.5 text-[15px]"></i>

                                                        <!-- View Mode -->
                                                        <div x-show="!editing"
                                                            x-transition:enter="transition ease-out duration-150"
                                                            x-transition:enter-start="opacity-0 scale-[0.98]"
                                                            x-transition:enter-end="opacity-100 scale-100"
                                                            class="flex-1 flex items-start justify-between">
                                                            <div>
                                                                <p class="text-[13px] font-semibold text-orange-700">
                                                                    Barang Batal ({{ $item->cancelled_qty }} pcs)</p>
                                                                <p class="text-xs text-orange-600 mt-0.5"
                                                                    x-text="reason ? reason : 'Belum ada alasan batal.'">
                                                                </p>
                                                            </div>
                                                            @if (empty($item->cancel_reason))
                                                                <button type="button" @click="editing = true"
                                                                    class="text-orange-600 hover:text-orange-800 p-1.5 bg-white rounded-md shadow-[0_1px_2px_rgba(0,0,0,0.05)] border border-orange-200 transition-all duration-150 active:scale-[0.96] shrink-0 ml-2">
                                                                    <i
                                                                        class="mgc mgc-edit-2-core-regular text-[13px]"></i>
                                                                </button>
                                                            @endif
                                                        </div>

                                                        <!-- Edit Mode -->
                                                        <form x-show="editing" style="display: none;"
                                                            x-transition:enter="transition ease-out duration-150"
                                                            x-transition:enter-start="opacity-0 scale-[0.98]"
                                                            x-transition:enter-end="opacity-100 scale-100"
                                                            action="{{ url('online-sales/items') }}/{{ $item->id }}/reason"
                                                            method="POST" class="flex-1 mt-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <p class="text-[13px] font-semibold text-orange-700 mb-1.5">
                                                                Edit Alasan Batal</p>
                                                            <x-textarea name="cancel_reason" x-model="reason"
                                                                rows="2" placeholder="Ketikkan alasan batal..."
                                                                class="!bg-white !border-orange-200 focus:!ring-orange-500 focus:!border-orange-500 !text-xs !p-2" />
                                                            <div class="flex justify-end gap-2 -mt-2 mb-1">
                                                                <button type="button"
                                                                    @click="editing = false; reason = {{ json_encode($item->cancel_reason ?? '') }}"
                                                                    class="px-2.5 py-1 text-xs font-medium text-slate-600 bg-white border border-slate-300 rounded hover:bg-slate-50 transition-all duration-150 active:scale-[0.96] shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                                                                    Batal
                                                                </button>
                                                                <x-button type="submit"
                                                                    class="!w-auto !px-2.5 !py-1 !text-xs !bg-orange-600 hover:!bg-orange-700 !rounded transition-all duration-150 active:scale-[0.96] shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                                                                    Simpan
                                                                </x-button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endif

                                                @if ($item->returned_qty > 0)
                                                    <div x-data="{ editing: false, reason: {{ json_encode($item->return_reason ?? '') }} }"
                                                        class="mt-2 p-2.5 bg-red-50/40 border-l-4 border-red-400 rounded-r-md flex items-start gap-2.5 shadow-sm transition-all duration-200 hover:bg-red-50/60">
                                                        <i
                                                            class="mgc mgc-warning-fill text-red-500 mt-0.5 text-[15px]"></i>

                                                        <!-- View Mode -->
                                                        <div x-show="!editing"
                                                            x-transition:enter="transition ease-out duration-150"
                                                            x-transition:enter-start="opacity-0 scale-[0.98]"
                                                            x-transition:enter-end="opacity-100 scale-100"
                                                            class="flex-1 flex items-start justify-between">
                                                            <div>
                                                                <p class="text-[13px] font-semibold text-red-700">
                                                                    Barang Retur ({{ $item->returned_qty }} pcs)</p>
                                                                <p class="text-xs text-red-600 mt-0.5"
                                                                    x-text="reason ? reason : 'Belum ada alasan retur.'">
                                                                </p>
                                                            </div>
                                                            @if (empty($item->return_reason))
                                                                <button type="button" @click="editing = true"
                                                                    class="text-red-600 hover:text-red-800 p-1.5 bg-white rounded-md shadow-[0_1px_2px_rgba(0,0,0,0.05)] border border-red-200 transition-all duration-150 active:scale-[0.96] shrink-0 ml-2">
                                                                    <i
                                                                        class="mgc mgc-edit-2-core-regular text-[13px]"></i>
                                                                </button>
                                                            @endif
                                                        </div>

                                                        <!-- Edit Mode -->
                                                        <form x-show="editing" style="display: none;"
                                                            x-transition:enter="transition ease-out duration-150"
                                                            x-transition:enter-start="opacity-0 scale-[0.98]"
                                                            x-transition:enter-end="opacity-100 scale-100"
                                                            action="{{ url('online-sales/items') }}/{{ $item->id }}/reason"
                                                            method="POST" class="flex-1 mt-1">
                                                            @csrf
                                                            @method('PUT')
                                                            <p class="text-[13px] font-semibold text-red-700 mb-1.5">
                                                                Edit Alasan Retur</p>
                                                            <x-textarea name="return_reason" x-model="reason"
                                                                rows="2" placeholder="Ketikkan alasan retur..."
                                                                class="!bg-white !border-red-200 focus:!ring-red-500 focus:!border-red-500 !text-xs !p-2" />
                                                            <div class="flex justify-end gap-2 -mt-2 mb-1">
                                                                <button type="button"
                                                                    @click="editing = false; reason = {{ json_encode($item->return_reason ?? '') }}"
                                                                    class="px-2.5 py-1 text-xs font-medium text-slate-600 bg-white border border-slate-300 rounded hover:bg-slate-50 transition-all duration-150 active:scale-[0.96] shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                                                                    Batal
                                                                </button>
                                                                <x-button type="submit"
                                                                    class="!w-auto !px-2.5 !py-1 !text-xs !bg-red-600 hover:!bg-red-700 !rounded transition-all duration-150 active:scale-[0.96] shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                                                                    Simpan
                                                                </x-button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-right font-medium text-slate-600">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4 text-center">
                                            @if ($item->cancelled_qty > 0 || $item->returned_qty > 0)
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <div class="flex items-center rounded-md bg-white border border-slate-200 overflow-hidden shadow-[0_1px_2px_rgba(0,0,0,0.02)]"
                                                        title="Kuantitas Awal">
                                                        <span
                                                            class="px-1.5 py-0.5 bg-slate-50 text-[10px] text-slate-500 font-medium border-r border-slate-200">Awal</span>
                                                        <span
                                                            class="px-2 py-0.5 text-[11px] text-slate-400 line-through">{{ $item->qty }}</span>
                                                    </div>
                                                    <i
                                                        class="mgc mgc-arrow-right-core-regular text-slate-300 text-[10px] opacity-75"></i>
                                                    <div class="flex items-center rounded-md bg-white border border-blue-200 overflow-hidden shadow-sm ring-1 ring-blue-50"
                                                        title="Sisa Kuantitas Aktif">
                                                        <span
                                                            class="px-1.5 py-0.5 bg-blue-50 text-[10px] text-blue-600 font-semibold border-r border-blue-200">Aktif</span>
                                                        <span
                                                            class="px-2 py-0.5 text-xs font-bold text-blue-700">{{ $activeQty }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <span
                                                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-slate-50 text-slate-700 font-bold border border-slate-100">
                                                    {{ $item->qty }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-right">
                                            @if ($item->cancelled_qty > 0 || $item->returned_qty > 0)
                                                <div class="flex flex-col items-end gap-1.5">
                                                    <div class="flex items-center rounded-md bg-white border border-slate-200 overflow-hidden shadow-[0_1px_2px_rgba(0,0,0,0.02)]"
                                                        title="Subtotal Awal">
                                                        <span
                                                            class="px-1.5 py-0.5 bg-slate-50 text-[10px] text-slate-500 font-medium border-r border-slate-200">Awal</span>
                                                        <span
                                                            class="px-2 py-0.5 text-[11px] text-slate-400 line-through">Rp
                                                            {{ number_format($item->qty * $item->price, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="flex items-center rounded-md bg-white border border-emerald-200 ring-1 ring-emerald-50 overflow-hidden shadow-sm transition-all duration-200"
                                                        title="Subtotal Aktif">
                                                        <span
                                                            class="px-1.5 py-0.5 bg-emerald-50 text-emerald-600 border-emerald-200 text-[10px] font-semibold border-r transition-colors">Aktif</span>
                                                        <span
                                                            class="px-2 py-0.5 text-[13px] font-bold text-emerald-700 transition-colors">Rp
                                                            {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="font-bold text-slate-800">Rp
                                                    {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-8 text-center text-slate-400 italic">
                                            Tidak ada item.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-slate-50 border-t border-slate-200">
                                <tr>
                                    <td colspan="3"
                                        class="px-5 py-4 text-right font-bold text-slate-700 uppercase text-xs">
                                        Total Qty Aktif:
                                    </td>
                                    <td class="px-5 py-4 text-center font-black text-blue-600">
                                        {{ $onlineSale->items->sum('qty') - $onlineSale->items->sum('cancelled_qty') - $onlineSale->items->sum('returned_qty') }}
                                    </td>
                                    <td class="px-5 py-4 text-right font-black text-slate-800">
                                        Rp {{ number_format($onlineSale->items->sum('subtotal'), 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.app>
