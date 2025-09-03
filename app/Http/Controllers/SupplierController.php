<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\OrderItem;
class SupplierController extends Controller
{
    // عرض كل الموردين ونموذج الإضافة في نفس الصفحة
    public function index()
    {
        $suppliers = Supplier::all();
        return view('dashboardcomponents.showuupplier', compact('suppliers'));
    }

    public function create()
    {
        return view('dashboardcomponents.addsuppler');
    }
    // تخزين مورد جديد
    public function store(Request $request)
    {
        $messages = [
            'name.required' => 'اسم المورد مطلوب',
            'name.string' => 'اسم المورد يجب أن يكون نصاً',
            'name.max' => 'اسم المورد يجب ألا يتجاوز 255 حرفًا',

            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل',

            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.regex' => 'رقم الهاتف يجب أن يحتوي على أرقام فقط',
            'phone.max' => 'رقم الهاتف لا يجب أن يزيد عن 15 رقمًا',

            'address.string' => 'العنوان يجب أن يكون نصًا',
        ];

        $request->validate([
            'name' => 'required|string|max:255',
           'phone' => 'required|regex:/^[0-9]+$/|max:15',

        ], $messages);

        Supplier::create($request->all());

        return redirect()->route('suppliers.index')->with('success', 'تم إضافة المورد بنجاح');
    }

    // عرض صفحة تعديل المورد
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('dashboardcomponents.editsupplier', compact('supplier'));
    }

    // تحديث بيانات المورد
    public function update(Request $request, $id)
    {
        $messages = [
            'name.required' => 'اسم المورد مطلوب',
            'name.string' => 'اسم المورد يجب أن يكون نصاً',
            'name.max' => 'اسم المورد يجب ألا يتجاوز 255 حرفًا',

            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل',

            'phone.required' => 'رقم الهاتف مطلوب',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصًا',
            'phone.max' => 'رقم الهاتف يجب ألا يتجاوز 15 رقمًا',

            'address.string' => 'العنوان يجب أن يكون نصًا',
        ];

        $request->validate([
            'name' => 'required|string|max:255',
          'phone' => 'required|regex:/^[0-9]+$/|max:15',

        ], $messages);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'تم تحديث بيانات المورد بنجاح');
    }

    // حذف المورد
    public function destroy($id)
    {
        Supplier::findOrFail($id)->delete();
        return redirect()->route('suppliers.index')->with('success', 'تم حذف المورد بنجاح');
    }

    public function statistics(Request $request)
    {
        $suppliers = Supplier::all();
        $selectedSupplier = null;
        $products = collect();
        $totalProfit = 0; // لتخزين إجمالي الربح
        $totalSold = 0; // لتخزين إجمالي عدد المنتجات المباعة

        if ($request->has('supplier_id') && $request->supplier_id != '') {
            $selectedSupplier = Supplier::find($request->supplier_id);
            if ($selectedSupplier) {
                $products = Product::with(['orderItems.order']) // تحميل العلاقة مع الطلب
                                    ->where('supplier_id', $selectedSupplier->id)
                                    ->get();

                // حساب إجمالي الربح وعدد المنتجات المباعة من الطلبات المشحونة فقط
                foreach ($products as $product) {
                    foreach ($product->orderItems as $orderItem) {
                        if ($orderItem->order && $orderItem->order->status === 'shipped') {
                            $totalSold += $orderItem->quantity; // إجمالي الكميات المباعة
                            $totalProfit += $orderItem->total_profit; // الربح من order_item
                        }
                    }
                }
            }
        }

        return view('dashboardcomponents.supplier.supplier_statistics', compact(
            'suppliers',
            'selectedSupplier',
            'products',
            'totalSold',
            'totalProfit'
        ));
    }



}
