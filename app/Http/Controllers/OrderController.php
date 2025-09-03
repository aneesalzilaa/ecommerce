<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function showOrders()
    {
        $orders = Order::with('customer')->orderBy('created_at', 'desc')->get(); // ترتيب من الأحدث إلى الأقدم
        return view('dashboard', compact('orders'));
    }

    public function checkout(Request $request)
    {
        // التحقق من وجود الفرع
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
        ]);

        $branch_id = $request->input('branch_id');
        $cartItems = $request->input('cart_items');

        if (empty($cartItems)) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        // استخدام id الزبون من guard الزبائن
        $customerId = auth('customer')->id();

        if (!$customerId) {
            return redirect()->back()->with('error', 'You must be logged in as a customer.');
        }

        // إنشاء الطلب
        $order = Order::create([
            'customer_id' => $customerId,
            'branch_id' => $branch_id,
            'status' => 'pending',
            'total_price' => $this->calculateTotalPrice($cartItems),
            'total_profit' => 0,
        ]);

        $totalOrderProfit = 0;

        foreach ($cartItems as $item) {
            $product = Product::find($item['product_id']);

            if (!$product) continue;

            $profitPerUnit = $product->profit;

            // التحقق من المربح، الكمية، وتوفر الكمية الكافية في المخزون
            if (
                $profitPerUnit <= 0 ||
                $item['quantity'] <= 0 ||
                $product->quantity < $item['quantity']
            ) {
                continue;
            }

            $itemProfit = floatval($profitPerUnit) * floatval($item['quantity']);
            $totalOrderProfit += $itemProfit;

            \Log::debug('تفاصيل الحساب:', [
                'product_id' => $product->id,
                'profit_per_unit' => $profitPerUnit,
                'quantity' => $item['quantity'],
                'item_profit' => $itemProfit
            ]);

            // إضافة العنصر إلى الطلب
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'cost_price' => $product->cost_price,
                'total_profit' => $itemProfit,
                'size' => $item['size'] ?? null,
            ]);

            // إنقاص الكمية المتوفرة من المنتج
            $product->quantity -= $item['quantity'];
            $product->save();
        }

        // تحديث الطلب بالمربح الكلي
        $order->update([
            'total_profit' => $totalOrderProfit,
        ]);

        // حذف السلة الخاصة بالزبون بعد تنفيذ الطلب
        CartItem::where('customer_id', $customerId)->delete();

        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('welcome')->with('success', 'Order placed successfully.');
    }

    // دالة لحساب إجمالي السعر
    private function calculateTotalPrice($cartItems)
    {
        $total = 0;
        foreach ($cartItems as $item) {
            $total += floatval($item['quantity']) * floatval($item['price']);
        }
        return $total;
    }

    public function index()
    {
        $customer = Auth::guard('customer')->user(); // تأكد أنك تستخدم جارد الزبائن
        $orders = Order::where('customer_id', $customer->id)->latest()->get();

        return view('Home_componat.ordar.myordars', compact('orders'));
    }


    public function show($id)
    {
        $order = Order::with('items.product', 'customer', 'branch')->findOrFail($id);

        // إرجاع الصفحة مع بيانات الطلب والزبون والفرع
        return view('dashboardcomponents.ordar.ordarview', compact('order'));
    }
    public function updateStatus(Request $request, $id)
    {
        // التحقق من المدخلات
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,canceled',
        ]);

        // العثور على الطلب باستخدام المعرف
        $order = Order::findOrFail($id);

        // تحديث حالة الطلب
        $order->status = $request->status;
        $order->save();

        // إعادة توجيه إلى تفاصيل الطلب مع رسالة نجاح
        return redirect()->route('order.show', $order->id)
                         ->with('success', 'تم تحديث حالة الطلب بنجاح!');
    }
    public function view(Order $order)
    {
        // إذا لم يكن الزبون مسجلًا الدخول باستخدام guard الخاص بالزبون
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('login_user');  // تأكد من أن مسار تسجيل الدخول صحيح
        }

        // التحقق من أن الطلب يخص الزبون الذي يتعامل مع الجلسة
        if ($order->customer_id !== Auth::guard('customer')->user()->id) {
            return redirect()->route('welcome')->with('error', 'You are not authorized to view this order.');
        }

        return view('Home_componat.ordar.myorderview', compact('order'));  // عرض الـ View الذي تستخدمه
    }
    public function statistics()
    {
        $totalOrders = Order::count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $canceledOrders = Order::where('status', 'canceled')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();

        $totalProfit = Order::where('status', 'shipped')->sum('total_profit');


        return view('dashboardcomponents.ordar.statistics', compact(
            'totalOrders', 'shippedOrders', 'canceledOrders',
            'deliveredOrders', 'pendingOrders', 'processingOrders',
            'totalProfit'
        ));
    }

}
