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
        Schema::create('ticket_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets');
            $table->string('qrcode');
            $table->date('booked_date');
            $table->date('paid_date')->nullable(); // karna gk langsung dibayar, dibolehkan kosong dulu
            $table->enum('status', ['paid-off', 'process']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // menghapus table karena ingin menambahkan table 
        Schema::dropIfExists('ticket_payments');
    }
};
