<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();
            $table->string('title', 200)->index();
            $table->string('author', 150)->index();
            $table->text('description');
            $table->decimal('rental_price', 10, 2)->default(0.00);
            $table->unsignedInteger('total_quantity')->default(1);
            $table->unsignedInteger('reserved_quantity')->default(0);
            $table->unsignedInteger('borrowed_quantity')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
