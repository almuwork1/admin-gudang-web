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
        Schema::create('package_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('tracking_number'); // nomor resi kurir balik
            $table->text('reason'); // alasan cancel/retur
            $table->enum('item_condition', ['good', 'damaged']);
            $table->enum('action_taken', ['restocked', 'rejected']);
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // admin yang unboxing
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_returns');
    }
};
