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
        Schema::create('chakdoles', function (Blueprint $table) {
            $table->id();
            $table->string('ride_name');
            $table->string('owner_name');
            $table->string('mobile');
            $table->string('ride_type');
            $table->integer('total_seats');
            $table->decimal('ticket_price', 10, 2);
            $table->decimal('daily_rent', 10, 2);
            $table->decimal('electricity_charge', 10, 2);
            $table->date('setup_date');
            $table->date('removal_date')->nullable();
            $table->foreignId('mela_id')->constrained('melas')->onDelete('cascade');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chakdoles');
    }
};
