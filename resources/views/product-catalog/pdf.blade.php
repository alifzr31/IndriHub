<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Katalog Produk - Prima Perabot</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-family: sans-serif;
            font-size: 26px;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .header p {
            margin: 5px 0 0 0;
            color: #64748b;
            font-size: 13px;
        }

        table.grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 10px;
        }

        td.grid-cell {
            width: 33.33%;
            padding: 6px;
            vertical-align: top;
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            background-color: #ffffff;
            box-sizing: border-box;
        }

        .img-container {
            text-align: center;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border-radius: 6px;
            padding: 5px;
            height: 160px;
            overflow: hidden;
        }

        .img-container img {
            max-width: 100%;
            max-height: 150px;
            object-fit: contain;
        }

        .img-placeholder {
            color: #cbd5e1;
            padding-top: 60px;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            background-color: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            margin-bottom: 6px;
        }

        .title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #0f172a;
            line-height: 1.3;
            height: 34px;
            overflow: hidden;
        }

        .price {
            font-size: 17px;
            font-weight: 900;
            color: #2563eb;
        }

        @page {
            margin: 40px;
        }

        #footer {
            position: fixed;
            bottom: -20px;
            left: 0px;
            right: 0px;
            height: 20px;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
            padding-top: 8px;
        }

        #footer table {
            width: 100%;
        }

        #footer td {
            padding: 0;
        }

        .pagenum:before {
            content: counter(page);
        }
    </style>
</head>

<body>
    <div id="footer">
        <table>
            <tr>
                <td style="text-align: left;">Dicetak pada: {{ $date }}</td>
                <td style="text-align: right;">Halaman <span class="pagenum"></span></td>
            </tr>
        </table>
    </div>

    <div class="header">
        <h1>KATALOG PRODUK - PRIMA PERABOT</h1>
        <p>Daftar Harga Offline</p>

        @if (isset($searchQuery) || isset($categoryName))
            <p style="margin-top: 5px; font-size: 11px; color: #3b82f6;">
                @if (isset($categoryName))
                    Kategori: <strong>{{ $categoryName }}</strong>
                @endif
                @if (isset($searchQuery) && isset($categoryName))
                    &nbsp;|&nbsp;
                @endif
                @if (isset($searchQuery))
                    Pencarian: <strong>"{{ $searchQuery }}"</strong>
                @endif
            </p>
        @endif
    </div>

    <table class="grid">
        @foreach ($products->chunk(3) as $chunk)
            <tr style="page-break-inside: avoid;">
                @foreach ($chunk as $product)
                    <td class="grid-cell">
                        <div class="card">
                            <div class="img-container">
                                @if ($product->product_image_url)
                                    <img src="{{ $product->product_image_url }}">
                                @else
                                    <div class="img-placeholder">No Image</div>
                                @endif
                            </div>
                            <div class="badge">
                                {{ $product->category ? $product->category->name : 'Tanpa Kategori' }}
                            </div>
                            <div class="title">{{ Str::limit($product->name, 45) }}</div>

                            <div>
                                <div class="price">
                                    {{ $product->offline_price ? $product->formatted_offline_price : '-' }}</div>
                            </div>
                        </div>
                    </td>
                @endforeach
                {{-- Pad empty columns to keep table layout tight --}}
                @for ($i = $chunk->count(); $i < 3; $i++)
                    <td style="border: none; background: transparent;"></td>
                @endfor
            </tr>
        @endforeach
    </table>
</body>

</html>
