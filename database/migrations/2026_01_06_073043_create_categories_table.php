<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Parent category (self relation)
            $table->unsignedBigInteger('parent_id')->nullable();

            $table->string('name');
            $table->string('slug')->unique();

            // SEO
            $table->text('description')->nullable();

            // Image
            $table->string('image')->nullable();

            // Status
            $table->boolean('status')->default(1);

            // Sorting
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            // Foreign key (self reference)
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
