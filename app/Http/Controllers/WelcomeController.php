<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Section;

class WelcomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // جلب آخر 10 منتجات بشرط أن الكمية أكبر من 0
        $products = Product::where('quantity', '>', 0)
            ->latest()
            ->take(10)
            ->get();

        // جلب جميع الأقسام
        $allSections = Section::all();
        $sections = Section::all();
        // جلب أكثر 4 منتجات تقييماً (فقط التي فيها كمية)
        $mostRatedProducts = Product::with('ratings')
            ->where('quantity', '>', 0)
            ->get()
            ->map(function ($product) {
                $product->average_rating = $product->ratings->avg('rating');
                return $product;
            })
            ->sortByDesc('average_rating')
            ->take(4);

        // جلب أكثر 4 منتجات مبيعاً (فقط التي فيها كمية)
        $mostSoldProducts = Product::withCount('orderItems')
            ->where('quantity', '>', 0)
            ->orderBy('order_items_count', 'desc')
            ->take(4)
            ->get();

        return view('welcome', compact('products', 'sections', 'mostRatedProducts', 'mostSoldProducts' , 'allSections'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function showCategoryProducts($id)
    {
        // جلب القسم مع المنتجات المرتبطة به (التي كميتها أكبر من 0)
        $section = Section::with(['products' => function($query) {
            $query->where('quantity', '>', 0);
        }])->findOrFail($id);

        // جلب كل الأقسام لعرضها في القائمة الجانبية أو الرئيسية
        $allSections = Section::all();

        return view('Home_componat.categoy', [
            'section' => $section,
            'products' => $section->products,
            'allSections' => $allSections,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
