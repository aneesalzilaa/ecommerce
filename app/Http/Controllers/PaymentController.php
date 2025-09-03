<?php

namespace App\Http\Controllers;

use App\Models\Payment; // استيراد موديل Payment
use App\Models\Supplier; // استيراد موديل Supplier
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // جلب المدفوعات مع الموردين
        $payments = Payment::with('supplier')->get();

        // جلب جميع الموردين
        $suppliers = Supplier::all();

        // حساب مجموع المدفوعات
        $totalPayments = $payments->sum('amount');

        // إرسال البيانات إلى العرض
        return view('dashboardcomponents.payments.payments', compact('payments', 'suppliers', 'totalPayments'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // جلب الموردين

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // التحقق من البيانات المدخلة
        $validatedData = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id', // التحقق من وجود المورد في الجدول
            'amount' => 'required|numeric|min:0', // التحقق من المبلغ المدفوع
        ], [
            'supplier_id.required' => 'المورد مطلوب.',
            'amount.required' => 'المبلغ المدفوع مطلوب.',
            'amount.numeric' => 'المبلغ المدفوع يجب أن يكون رقمًا.',
        ]);

        // البحث عن سجل الدفع الموجود للمورد
        $paymentRecord = Payment::where('supplier_id', $validatedData['supplier_id'])->first();

        // إذا كان يوجد سجل للدفع
        if ($paymentRecord) {
            // إضافة المبلغ المدفوع إلى المبلغ الموجود
            $paymentRecord->amount -= $validatedData['amount'];
            $paymentRecord->save(); // حفظ التعديلات في السجل
        } else {
            // إذا لم يوجد سجل، نقوم بإنشاء سجل دفع جديد
            $payment = new Payment();
            $payment->supplier_id = $validatedData['supplier_id'];
            $payment->amount = $validatedData['amount'];
            $payment->save(); // حفظ المدفوعات في جدول المدفوعات
        }

        return redirect()->route('payments.index')->with('success', 'تم تحديث الدفع بنجاح.');
    }




    // باقي الطرق كما هي
}

