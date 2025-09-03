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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('purchase_price', 10, 2); // سعر الشراء
            $table->decimal('sale_price', 10, 2);     // سعر المبيع
            $table->decimal('profit', 10, 2)->nullable(); // الربح
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade'); // الربط مع المورد
            $table->foreignId('section_id')->constrained()->onDelete('cascade');  // الربط مع القسم (Section)
            $table->json('sizes')->nullable(); // القياسات (إمكانية أن تكون فارغة)
            $table->integer('quantity')->default(0); // الكمية (افتراضيًا 0)
            $table->string('image')->nullable(); // صورة المنتج (يمكن أن تكون فارغة)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
