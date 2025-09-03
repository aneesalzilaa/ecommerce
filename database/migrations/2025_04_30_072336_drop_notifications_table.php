<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // لم يتم القيام بأي شيء في هذه المرحلة لأننا نريد فقط حذف الجدول
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // حذف جدول الإشعارات
        Schema::dropIfExists('notifications');
    }
};
