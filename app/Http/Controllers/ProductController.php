<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Section;
use App\Models\Payment;
use App\Notifications\ProductUpdated;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // عرض جميع المنتجات
    public function index()
    {
        $products = Product::with('supplier', 'section')->get(); // جلب المنتجات مع الموردين والأقسام
        return view('dashboardcomponents.product.index', compact('products')); // تحديد المسار الجديد
    }

    // عرض صفحة إضافة منتج جديد
    public function create()
    {
        $suppliers = Supplier::all(); // جلب جميع الموردين
        $sections = Section::all(); // جلب جميع الأقسام
        return view('dashboardcomponents.product.create', compact('suppliers', 'sections')); // تحديد المسار الجديد
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'purchase_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'quantity' => 'required|integer',
            'sizes' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'section_id' => 'required|exists:sections,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'اسم المنتج مطلوب.',
            'name.string' => 'اسم المنتج يجب أن يكون نصًا.',
            'purchase_price.required' => 'سعر الشراء مطلوب.',
            'purchase_price.numeric' => 'سعر الشراء يجب أن يكون رقمًا.',
            'sale_price.required' => 'سعر المبيع مطلوب.',
            'sale_price.numeric' => 'سعر المبيع يجب أن يكون رقمًا.',
            'quantity.required' => 'الكمية مطلوبة.',
            'quantity.integer' => 'الكمية يجب أن تكون عددًا صحيحًا.',
            'sizes.string' => 'القياسات يجب أن تكون نصًا.',
            'supplier_id.required' => 'المورد مطلوب.',
            'supplier_id.exists' => 'المورد المختار غير موجود.',
            'section_id.required' => 'القسم مطلوب.',
            'section_id.exists' => 'القسم المختار غير موجود.',
            'image.image' => 'يجب أن تكون الصورة من نوع صورة (JPG, JPEG, PNG).',
            'image.mimes' => 'نوع الصورة يجب أن يكون أحد الأنواع: JPG, JPEG, PNG.',
            'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2 ميجابايت.',
        ]);

        // حساب الربح
        $validatedData['profit'] = $validatedData['sale_price'] - $validatedData['purchase_price'];

        // إذا تم تحميل صورة
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validatedData['image'] = $imagePath;
        }

        // إنشاء المنتج
        $product = Product::create($validatedData);

        // حساب المبلغ الذي يجب دفعه للمورد (سعر الشراء * الكمية)
        $amountToPay = $product->purchase_price * $product->quantity;

        // التحقق إذا كان هناك سجل دفع موجود للمورد
        $paymentRecord = Payment::where('supplier_id', $product->supplier_id)->first();

        if ($paymentRecord) {
            $paymentRecord->amount += $amountToPay;
            $paymentRecord->save();
        } else {
            Payment::create([
                'supplier_id' => $product->supplier_id,
                'amount' => $amountToPay,
                'payment_date' => now(),
            ]);
        }

        // إرسال إشعار إضافة المنتج
        $product->notify(new ProductUpdated($product, 'add'));

        return redirect()->route('products.index')->with('success', 'تم إضافة المنتج بنجاح');
    }

    // عرض صفحة تعديل المنتج
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all();
        $sections = Section::all();
        return view('dashboardcomponents.product.edit', compact('product', 'suppliers', 'sections')); // تحديد المسار الجديد
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'purchase_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'quantity' => 'required|integer',
            'sizes' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
            'section_id' => 'required|exists:sections,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'name.required' => 'اسم المنتج مطلوب.',
            'name.string' => 'اسم المنتج يجب أن يكون نصًا.',
            'purchase_price.required' => 'سعر الشراء مطلوب.',
            'purchase_price.numeric' => 'سعر الشراء يجب أن يكون رقمًا.',
            'sale_price.required' => 'سعر المبيع مطلوب.',
            'sale_price.numeric' => 'سعر المبيع يجب أن يكون رقمًا.',
            'quantity.required' => 'الكمية مطلوبة.',
            'quantity.integer' => 'الكمية يجب أن تكون عددًا صحيحًا.',
            'sizes.string' => 'القياسات يجب أن تكون نصًا.',
            'supplier_id.required' => 'المورد مطلوب.',
            'supplier_id.exists' => 'المورد المختار غير موجود.',
            'section_id.required' => 'القسم مطلوب.',
            'section_id.exists' => 'القسم المختار غير موجود.',
            'image.image' => 'يجب أن تكون الصورة من نوع صورة.',
            'image.mimes' => 'نوع الصورة يجب أن يكون JPG أو JPEG أو PNG.',
            'image.max' => 'حجم الصورة يجب أن لا يتجاوز 2 ميجابايت.',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validatedData['image'] = $imagePath;
        }

        $validatedData['profit'] = $validatedData['sale_price'] - $validatedData['purchase_price'];

        $product->update($validatedData);

        $amountToPay = $validatedData['purchase_price'] * $validatedData['quantity'];

        $payment = Payment::where('supplier_id', $product->supplier_id)->first();

        if ($payment) {
            $payment->update([
                'amount' => $amountToPay,
                'payment_date' => now(),
            ]);
        } else {
            Payment::create([
                'supplier_id' => $product->supplier_id,
                'amount' => $amountToPay,
                'payment_date' => now(),
            ]);
        }

        $product->notify(new ProductUpdated($product, 'update'));

        return redirect()->route('products.index')->with('success', 'تم تحديث المنتج والمدفوعات بنجاح');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        $product->notify(new ProductUpdated($product, 'delete'));

        return redirect()->route('products.index')->with('success', 'تم حذف المنتج بنجاح');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        $sameSectionProducts = Product::where('section_id', $product->section_id)
                                      ->where('id', '!=', $product->id)
                                      ->latest()
                                      ->take(4)
                                      ->get();

        $sizes = !empty($product->sizes) ? preg_split('/\s+/', trim($product->sizes)) : [];

        return view('Home_componat.product.show', compact('product', 'sizes', 'sameSectionProducts'));
    }

    public function outOfStock()
    {
        $products = Product::where('quantity', 0)->get();
        return view('dashboardcomponents.out_ofstock', compact('products'));
    }
}
