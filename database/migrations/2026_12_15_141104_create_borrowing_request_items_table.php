<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowing_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_request_id')
                ->constrained('borrowing_requests')
                ->cascadeOnDelete();
            $table->foreignId('book_id')
                ->constrained('books')
                ->restrictOnDelete();
            $table->decimal('price_at_request', 10, 2);
            $table->date('expected_return_date');
            $table->date('actual_return_date')->nullable();
            $table->string('item_status', 25)->default('pending');
            $table->timestamps();

            $table->unique(['borrowing_request_id', 'book_id']);
            $table->index(['item_status', 'expected_return_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowing_request_items');
    }
};
