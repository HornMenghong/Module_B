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
            $table->string('gtin', 14)->unique();
            $table->string('name_en');
            $table->string('name_fr');
            $table->text('description_en');
            $table->text('description_fr');
            $table->string('brand');
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('country_of_origin')->default('France');
            $table->decimal('gross_weight');
            $table->decimal('net_weight');
            $table->string('weight_unit');

            $table->string('image_path')->nullable();
            $table->string('is_hidden')->default(false);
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
