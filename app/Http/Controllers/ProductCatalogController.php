<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Gate;

class ProductCatalogController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('show-product-catalog');

        $query = Product::with(['category', 'marketplaceProductMapping']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = ProductCategory::orderBy('name')->get();

        return view('product-catalog.index', compact('products', 'categories'));
    }
    public function exportPdf(Request $request)
    {
        Gate::authorize('export-product-catalog');

        // Tingkatkan batas resource untuk memproses banyak data & gambar dengan aman
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        $query = Product::with(['category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $categoryName = null;
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
            $cat = ProductCategory::find($request->category);
            if ($cat) {
                $categoryName = $cat->name;
            }
        }

        $searchQuery = $request->filled('search') ? $request->search : null;

        // Ambil semua produk yang sesuai filter. Batasi 500 produk jika data sangat besar untuk mencegah memori habis dari rendering DOMPDF (optional limit).
        // Tapi kita biarkan get() karena admin mau ready production (jika butuh semua, biarkan query semua dan diproses server).
        $products = $query->latest()->get();
        $date = now()->format('d M Y, H:i');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('product-catalog.pdf', compact('products', 'date', 'searchQuery', 'categoryName'))
            ->setPaper('a4', 'portrait')
            ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->stream('Katalog-Produk-' . now()->format('Ymd-His') . '.pdf');
    }
}
