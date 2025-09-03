<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
class CustomerController extends Controller
{
    // إظهار نموذج تسجيل الدخول
    public function showLoginForm()
    {
        return view('Home_componat.login');
    }

    // إظهار نموذج التسجيل
    public function showRegistrationForm()
    {
        return view('Home_componat.register');
    }
    public function login(Request $request)
{
    $request->validate([
        'phone' => 'required|string|max:15',
        'password' => 'required|string|min:6',
    ]);

    $customer = Customer::where('phone', $request->phone)->first();

    if ($customer && Hash::check($request->password, $customer->password)) {
        Auth::guard('customer')->login($customer);
        $request->session()->regenerate(); // لضمان الأمان
        return redirect()->route('welcome')->with('success', 'أهلاً بعودتك!');
    }

    return back()->withErrors([
        'phone' => 'رقم الهاتف أو كلمة المرور غير صحيحة.',
    ]);
}


    // صفحة الحساب
    public function edit()
    {
        // إذا لم يكن المستخدم مسجلًا الدخول، إعادة توجيه إلى صفحة تسجيل الدخول
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('login_user');  // تأكد من أنك قد أعددت المسار بشكل صحيح
        }

        return view('Home_componat.Account');
    }

    // تحديث حساب المستخدم
    public function update(Request $request)
    {
        $user = auth()->guard('customer')->user();

        if (!$user) {
            return redirect()->route('login_user');  // إعادة التوجيه إلى صفحة تسجيل الدخول إذا لم يكن المستخدم مسجلًا
        }

        // التحقق من المدخلات
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15|unique:customers,phone,' . $user->id,
            'address' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        // تحديث بيانات المستخدم
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('welcome')->with('success', 'Account updated successfully!');
    }

    // حذف الحساب
    public function destroy()
    {
        $user = auth()->guard('customer')->user();

        if (!$user) {
            return redirect()->route('login_user');  // إعادة التوجيه إلى صفحة تسجيل الدخول إذا لم يكن المستخدم مسجلًا
        }

        $user->delete();
        auth()->guard('customer')->logout();

        return redirect()->route('welcome')->with('success', 'Account deleted successfully!');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout(); // تسجيل الخروج من الحارس المخصص
        $request->session()->invalidate(); // إبطال الجلسة
        $request->session()->regenerateToken(); // تجديد التوكن لأسباب أمنية

        // إعادة التوجيه إلى صفحة تسجيل الدخول الخاصة بك
        return redirect()->route('login_user');
    }
    // دالة لتخزين بيانات الزبون
    public function store(Request $request)
    {
        // التحقق من البيانات المدخلة
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email', // تحقق من البريد الإلكتروني في جدول الزبائن
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed', // تحقق من كلمة السر وتأكيدها
        ]);

        // إذا كانت البيانات غير صحيحة، قم بإعادة إرسال الخطأ للمستخدم
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // إنشاء الزبون الجديد
        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password), // تشفير كلمة المرور
        ]);

        // إعادة التوجيه مع رسالة نجاح بعد إنشاء الزبون
        return redirect()->route('login_user')->with('success', 'تم إنشاء الحساب بنجاح!');
    }
}

