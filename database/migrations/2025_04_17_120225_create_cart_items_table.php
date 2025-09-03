<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_cart_items_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartItemsTable extends Migration
{
    public function up()
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade'); // ارتباط بالزبون
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // ارتباط بالمنتج
            $table->integer('quantity')->default(1); // كمية المنتج
            $table->timestamps(); // تاريخ الإنشاء والتحديث
        });
    }

    public function down()
    {
        Schema::dropIfExists('cart_items');
    }
}
// app/Models/CartItem.php

