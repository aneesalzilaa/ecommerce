<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary(); // ID بالإستخدام UUID
            $table->string('type'); // نوع الإشعار مثل: ProductUpdated
            $table->morphs('notifiable'); // لربط الإشعار بالكائن الذي سيتم إشعاره (مثلاً المستخدم)
            $table->text('data'); // البيانات بتنسيق JSON (معلومات الإشعار)
            $table->timestamp('read_at')->nullable(); // التاريخ الذي تم فيه قراءة الإشعار
            $table->timestamps(); // تاريخ الإنشاء و التحديث

            // إضافة حقول إضافية (إن لزم الأمر) لتخزين تفاصيل أخرى للإشعار
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // من قام بإنشاء الإشعار (مستخدم المسؤول)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
