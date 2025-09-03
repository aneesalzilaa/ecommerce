<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureCustomerIsAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // إذا لم يكن المستخدم مسجلاً الدخول باستخدام guard 'customer'
        if (!Auth::guard('customer')->check()) {
            // إعادة التوجيه إلى صفحة تسجيل الدخول الخاصة بك
            return redirect()->route('login_user');  // تأكد من أن لديك هذا المسار
        }

        return $next($request);
    }
}
