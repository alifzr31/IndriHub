<x-layouts.app title="Detail Penjualan Offline - IndriHub">

    <div class="max-w-5xl mx-auto pb-6 h-full flex flex-col">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('offline-sales.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1 mb-2 transition-colors">
                    <i class="mgc mgc-arrow-left-core-regular text-base"></i> Kembali ke Daftar
                </a>
                <h1 class="text-2xl font-bold text-slate-800 mb-1 flex items-center gap-2">
                    <i class="mgc mgc-shop-core-regular text-blue-600"></i>
                    Detail Penjualan Offline
                </h1>
                <p class="text-sm text-slate-500">ID Transaksi: {{ substr($offlineSale->id, 0, 8) }} &bull; Tanggal:
                    {{ $offlineSale->formatted_transaction_date_short }}</p>
            </div>
            <div class="flex items-center gap-2">
                @if ($offlineSale->payment_status === \App\Enums\PaymentStatus::PAID)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold border border-emerald-200">
                        <i class="mgc mgc-check-circle-core-regular text-lg"></i> Lunas
                    </span>
                @elseif ($offlineSale->payment_status === \App\Enums\PaymentStatus::PARTIAL)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-orange-50 text-orange-700 text-sm font-semibold border border-orange-200">
                        <i class="mgc mgc-time-core-regular text-lg"></i> Dibayar Sebagian
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-sm font-semibold border border-red-200">
                        <i class="mgc mgc-close-circle-core-regular text-lg"></i> Belum Lunas
                    </span>
                @endif
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-100 flex items-center gap-3">
                <i class="mgc mgc-check-circle-core-regular text-xl"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-xl border border-red-100 flex items-center gap-3">
                <i class="mgc mgc-warning-core-regular text-xl"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Detail Konsumen & Ringkasan -->
            <div class="lg:col-span-1 flex flex-col gap-6">
                <!-- Data Konsumen -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-user-3-core-regular text-slate-500"></i>
                            Informasi Konsumen
                        </h2>
                    </div>
                    <div class="p-5 flex flex-col gap-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">Nama</p>
                            <p class="text-sm font-medium text-slate-800">{{ $offlineSale->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">No.
                                Handphone/WA</p>
                            <div class="flex items-center justify-between">
                                <p class="text-sm text-slate-700 font-medium">
                                    {{ $offlineSale->customer_phone_number ?? '-' }}</p>
                                @if ($offlineSale->customer_phone_number)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $offlineSale->customer_phone_number) }}"
                                        target="_blank"
                                        class="p-1.5 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition-colors"
                                        title="Hubungi via WhatsApp">
                                        <i class="mgc mgc-whatsapp-core-regular text-lg"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div>
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">Alamat
                                Lengkap</p>
                            <p class="text-sm text-slate-700 leading-relaxed">
                                {{ $offlineSale->customer_address ?? '-' }}</p>
                        </div>
                        @if ($offlineSale->notes)
                            <div class="pt-4 border-t border-slate-100">
                                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-1">
                                    Catatan</p>
                                <p
                                    class="text-sm text-slate-600 italic bg-amber-50 p-3 rounded-lg border border-amber-100/50">
                                    {{ $offlineSale->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Grand Total -->
                <div class="bg-slate-800 rounded-2xl shadow-sm overflow-hidden text-white relative">
                    <div class="absolute -right-6 -top-6 opacity-10">
                        <i class="mgc mgc-wallet-3-core-regular text-9xl"></i>
                    </div>
                    <div class="p-6 relative z-10">
                        <p class="text-slate-300 text-sm font-medium mb-1">Grand Total</p>
                        <h2 class="text-3xl font-bold tracking-tight">{{ $offlineSale->formatted_grand_total }}</h2>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Item Pembelian & Riwayat Pembayaran -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <!-- Item Pembelian -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-shopping-bag-3-core-regular text-slate-500"></i>
                            Item Pembelian
                        </h2>
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600">
                            {{ $offlineSale->offlineSaleItems->sum('qty') }} Barang
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead
                                class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px] font-semibold tracking-wider">
                                <tr>
                                    <th scope="col" class="px-5 py-3">Produk</th>
                                    <th scope="col" class="px-5 py-3 text-right">Harga</th>
                                    <th scope="col" class="px-5 py-3 text-center">Qty</th>
                                    <th scope="col" class="px-5 py-3 text-center">Diskon</th>
                                    <th scope="col" class="px-5 py-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($offlineSale->offlineSaleItems as $item)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-5 py-4">
                                            <p class="font-medium text-slate-800">{{ $item->product->name ?? '-' }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">{{ $item->product->code ?? '' }}
                                            </p>
                                        </td>
                                        <td class="px-5 py-4 text-right whitespace-nowrap">{{ $item->formatted_price }}
                                        </td>
                                        <td class="px-5 py-4 text-center">{{ $item->qty }}</td>
                                        <td class="px-5 py-4 text-center">
                                            @if ($item->discount_percent > 0)
                                                <span
                                                    class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-red-50 text-red-700">
                                                    {{ $item->discount_percent }}%
                                                </span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-right font-medium text-slate-800 whitespace-nowrap">
                                            {{ $item->formatted_subtotal }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Riwayat Pembayaran (Invoices) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                        <h2 class="text-base font-semibold text-slate-800 flex items-center gap-2">
                            <i class="mgc mgc-bill-core-regular text-slate-500"></i>
                            Riwayat Pembayaran
                        </h2>
                    </div>

                    <div class="p-5">
                        @if ($offlineSale->offlineSaleInvoices->count() > 0)
                            <div class="space-y-4">
                                @foreach ($offlineSale->offlineSaleInvoices as $invoice)
                                    <div
                                        class="flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-xl border border-slate-100 bg-slate-50/50 gap-4">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="h-10 w-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                                <i class="mgc mgc-check-circle-core-regular text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-800">
                                                    {{ $invoice->invoice_number }}</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span
                                                        class="text-xs text-slate-500">{{ $invoice->translated_created_at }}</span>
                                                    <span class="text-slate-300">&bull;</span>
                                                    <span
                                                        class="text-[10px] font-semibold uppercase tracking-wider text-blue-600">{{ $invoice->invoice_type_label }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <div class="text-right">
                                                <p
                                                    class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold mb-0.5">
                                                    Nominal Dibayar</p>
                                                <p class="text-lg font-bold text-emerald-600">
                                                    {{ $invoice->formatted_current_paid_amount }}</p>
                                            </div>
                                            @can('show-offline-sale')
                                                <a href="{{ route('offline-sales.invoices.pdf', [$offlineSale->id, $invoice->id]) }}"
                                                    target="_blank"
                                                    class="h-10 w-10 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 flex items-center justify-center transition-all shadow-sm"
                                                    title="Cetak PDF">
                                                    <i class="mgc mgc-pdf-core-regular text-xl"></i>
                                                </a>
                                            @endcan
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div
                                    class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 text-slate-400 mb-3">
                                    <i class="mgc mgc-close-core-regular text-2xl"></i>
                                </div>
                                <p class="text-sm font-medium text-slate-600">Belum ada riwayat pembayaran.</p>
                                <p class="text-xs text-slate-400 mt-1">Transaksi ini belum menerima pembayaran sama
                                    sekali.</p>
                            </div>
                        @endif

                        @php
                            $totalPaidSoFar = $offlineSale->offlineSaleInvoices->sum('current_paid_amount');
                            $balanceDue = $offlineSale->grand_total - $totalPaidSoFar;
                        @endphp

                        @if ($balanceDue > 0 && $offlineSale->payment_status === \App\Enums\PaymentStatus::PARTIAL)
                            <div class="mt-6 pt-6 border-t border-slate-100">
                                <div
                                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-orange-50 border border-orange-100 mb-4">
                                    <div>
                                        <p class="text-sm font-semibold text-orange-800">Sisa Tagihan (Balance Due)</p>
                                        <p class="text-xs text-orange-600 mt-1">Lakukan pelunasan untuk menyelesaikan
                                            transaksi ini.</p>
                                    </div>
                                    <p class="text-xl font-bold text-orange-700 whitespace-nowrap">
                                        {{ $offlineSale->formatted_balance_due }}</p>
                                </div>

                                @can('create-offline-sale')
                                    <form action="{{ route('offline-sales.invoices.store', $offlineSale->id) }}"
                                        method="POST" class="flex flex-col sm:flex-row gap-3">
                                        @csrf
                                        <div class="relative flex-1">
                                            <div
                                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-slate-500 sm:text-sm font-medium">Rp</span>
                                            </div>
                                            <input type="number" name="current_paid_amount" value="{{ $balanceDue }}" min="0"
                                                class="pl-10 block w-full rounded-lg border-slate-200 bg-slate-100 text-slate-500 text-sm shadow-sm focus:ring-0 focus:border-slate-200"
                                                readonly required>
                                        </div>
                                        <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-all duration-150 ease-out shadow-sm whitespace-nowrap">
                                            <i class="mgc mgc-check-circle-core-regular text-lg"></i>
                                            Bayar Pelunasan
                                        </button>
                                    </form>
                                    @error('current_paid_amount')
                                        <p class="text-[11px] text-red-500 mt-2">{{ $message }}</p>
                                    @enderror
                                @endcan
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-layouts.app>
