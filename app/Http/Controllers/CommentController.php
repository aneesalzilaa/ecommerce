<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Product $product)
    {
        // عرض التعليقات الخاصة بالمنتج
        $comments = $product->comments()->with('customer')->get(); // إضافة customer للحصول على معلومات المستخدم
        return view('Home_componat.product.show', compact('product', 'comments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Product $product)
    {
        // إظهار النموذج لإضافة تعليق جديد
        return view('comments.create', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'content' => 'required|string|max:1000', // التحقق من محتوى التعليق
        ]);

        // إضافة التعليق
        $comment = new Comment();
        $comment->content = $request->content;
        $comment->product_id = $product->id; // استخدام معلمة المنتج هنا
        $comment->customer_id = Auth::id(); // الحصول على معرف المستخدم الحالي
        $comment->save();

        return redirect()->route('products.show', $product->id)->with('success', 'Your review has been added.');
    }


    /**
     * Display the specified resource.
     */
    public function show()
    {
        $comments = Comment::with('customer')->get(); // تحميل صاحب التعليق
        return view('dashboardcomponents.comannts', compact('comments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        // عرض النموذج لتعديل التعليق
        return view('comments.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'content' => 'required|string|max:1000', // التحقق من محتوى التعليق
        ]);

        // تحديث التعليق
        $comment->content = $request->content;
        $comment->save();

        return redirect()->route('Home_componat.product.show', $comment->product_id)->with('success', 'Your review has been updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $comment = Comment::findOrFail($id);
    $comment->delete();

    return redirect()->back()->with('success', 'تم حذف التعليق بنجاح');
}

}
