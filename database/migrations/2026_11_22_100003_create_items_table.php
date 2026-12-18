<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('category', 20)->default('photocard'); // photocard | album | merch | other
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('album_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->nullable();
            $table->string('version', 100)->nullable();
            $table->string('card_type', 30)->nullable();
            $table->string('status', 10)->default('owned'); // owned | wishlist
            $table->boolean('for_trade')->default(false);
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedBigInteger('price')->nullable();        // harga beli per pcs (Rupiah)
            $table->unsignedBigInteger('target_price')->nullable(); // target harga wishlist per pcs
            $table->date('purchased_at')->nullable();
            $table->string('source', 100)->nullable();
            $table->string('condition', 30)->nullable();
            $table->text('notes')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->index(['status', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
