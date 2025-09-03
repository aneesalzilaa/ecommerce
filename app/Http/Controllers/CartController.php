<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Branch;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // عرض محتويات السلة
    public function index()
    {
        $customer = Auth::guard('customer')->user(); // تأكد من استخدام الـ guard المناسب
        $cartItems = CartItem::where('customer_id', $customer->id)->get();

        // الحصول على جميع الأفرع من جدول Branch
        $branches = Branch::all(); // افترض أن اسم جدول الأفرع هو Branch

        // حساب المجموع الكلي (مجموع جميع العناصر في السلة)
        $totalAmount = $cartItems->sum(function($item) {
            return $item->product->sale_price * $item->quantity;
        });

        // إعادة العرض مع الأفرع
        return view('Home_componat.card.cardshop', compact('cartItems', 'totalAmount', 'branches'));
    }

    public function addToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $customer = Auth::guard('customer')->user();

        // التحقق إذا كان المنتج موجوداً في السلة للزبون
        $cartItem = CartItem::where('customer_id', $customer->id)
                            ->where('product_id', $productId)
                            ->first();

        if ($cartItem) {
            // إذا كان المنتج موجود بالفعل في السلة، نقوم بتحديث الكمية
            $cartItem->quantity += $request->quantity;
            $cartItem->size = $request->size;  // تحديث القياس الذي اختاره الزبون
            $cartItem->save();
        } else {
            // إذا لم يكن موجود، نقوم بإضافته للسلة
            CartItem::create([
                'customer_id' => $customer->id,
                'product_id' => $productId,
                'quantity' => $request->quantity,
                'size' => $request->size,  // تخزين القياس الذي اختاره الزبون
            ]);
        }

        // إعادة التوجيه إلى صفحة السلة
        return redirect()->route('cart.index');
    }



    // تحديث الكمية في السلة
    public function updateQuantity(Request $request, $cartItemId)
    {
        // العثور على العنصر المطلوب في السلة
        $cartItem = CartItem::findOrFail($cartItemId);

        // تحديث الكمية بناءً على الطلب
        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        // إعادة التوجيه إلى صفحة السلة
        return redirect()->route('cart.index');
    }

    // حذف منتج من السلة
    public function removeFromCart($cartItemId)
    {
        // العثور على العنصر المطلوب حذفه من السلة
        $cartItem = CartItem::findOrFail($cartItemId);
        $customer = Auth::guard('customer')->user();

        // التحقق من أن الزبون هو من قام بإضافة العنصر
        if ($cartItem->customer_id == $customer->id) {
            $cartItem->delete();
        }

        // إعادة التوجيه إلى صفحة السلة
        return redirect()->route('cart.index');
    }
}
