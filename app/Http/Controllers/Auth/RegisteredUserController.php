<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // التحقق من البيانات المدخلة مع تخصيص رسائل الخطأ
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,user'],
        ], [
            // تخصيص رسائل الخطأ
            'name.required' => 'الاسم مطلوب.',
            'name.string' => 'الاسم يجب أن يكون نصًا.',
            'name.max' => 'الاسم يجب أن لا يزيد عن 255 حرفًا.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني يجب أن يكون عنوان بريد إلكتروني صالح.',
            'email.unique' => 'البريد الإلكتروني هذا مستخدم بالفعل.',
            'email.lowercase' => 'البريد الإلكتروني يجب أن يكون بالحروف الصغيرة.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
            'role.required' => 'نوع المستخدم مطلوب.',
            'role.in' => 'نوع المستخدم يجب أن يكون إما "أدمن" أو "مستخدم عادي".',
        ]);

        // إنشاء المستخدم وتخزينه في قاعدة البيانات
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // إطلاق الحدث بعد التسجيل
        event(new Registered($user));

        // تسجيل الدخول مباشرة بعد إنشاء الحساب
        Auth::login($user);

        // إعادة التوجيه إلى لوحة التحكم أو الصفحة المناسبة
        return redirect(route('dashboard', absolute: false));
    }
}
