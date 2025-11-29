<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('carts', function (Blueprint $table) {
        $table->id('cart_id');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('product_id')->constrained('products', 'product_id')->onDelete('cascade');
        $table->integer('quantity')->default(1);
        $table->timestamp('added_at')->useCurrent();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
