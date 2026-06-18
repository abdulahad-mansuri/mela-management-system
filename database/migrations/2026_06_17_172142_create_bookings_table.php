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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_id')->unique();
            $table->foreignId('mela_id')->constrained('melas')->onDelete('cascade');
            $table->string('visitor_name');
            $table->string('mobile');
            $table->date('booking_date');
            $table->decimal('total_amount', 10, 2);
            $table->string('transaction_id');
            $table->string('payment_screenshot')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->string('payment_status')->default('pending'); // pending, paid, rejected
            $table->string('booking_status')->default('pending'); // pending, approved, rejected
            $table->string('rejection_reason')->nullable();
            $table->text('ride_ids')->nullable(); // JSON array of ride IDs
            $table->string('ticket_number')->nullable(); // links to generated entry ticket number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
