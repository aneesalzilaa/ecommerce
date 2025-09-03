<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * عرض الإشعارات
     */
    public function index()
    {
        // جلب الإشعارات وترتيبها حسب التاريخ (الأحدث أولًا)
        $notifications = Notification::orderBy('created_at', 'desc')->paginate(10);

        // التأكد من فك تشفير البيانات إذا كانت بصيغة JSON
        foreach ($notifications as $notification) {
            if (is_string($notification->data)) {
                $notification->data = json_decode($notification->data, true); // فك التشفير إذا كانت JSON
            }
        }

        // عرض الإشعارات في الـ view
        return view('dashboardcomponents.netifecation', compact('notifications'));
    }
}
