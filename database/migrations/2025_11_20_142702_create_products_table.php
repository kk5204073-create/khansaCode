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
        $table->engine = 'InnoDB';
        $table->id();
        $table->string('heading');
        $table->string('description');
        $table->string('image');
        $table->string('quantity');
        $table->decimal('price', 8, 2);
        $table->string('subcategory')->nullable();

        // correct FK column
        $table->unsignedBigInteger('category_id')->nullable();

        // foreign key
        $table->foreign('category_id')
              ->references('id')
              ->on('categories')
              ->onDelete('set null');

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
