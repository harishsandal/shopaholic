<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('customer_id')->constrained('customer')->onDelete('cascade');
            $table->string('email');
            $table->string('mobile_number');
            $table->string('city');
            $table->string('state');
            $table->text('address');
            $table->decimal('shipping_amount', 10, 2);
            $table->decimal('total', 10, 2);
            $table->enum('description', [
				'pending',
				'processing',
				'complete',
				'cancel',
			])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
