<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerIdToOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
	{
		if (!Schema::hasColumn('orders', 'customer_id')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->foreignId('customer_id')
					  ->nullable()
					  ->constrained('customer')
					  ->onDelete('set null');
			});
		}
	}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
	{
		if (Schema::hasColumn('orders', 'customer_id')) {
			Schema::table('orders', function (Blueprint $table) {
				$table->dropForeign(['customer_id']);
				$table->dropColumn('customer_id');
			});
		}
	}
}
