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
        Schema::table('chakdoles', function (Blueprint $table) {
            $table->string('image')->nullable()->after('ride_name');
            $table->string('waiting_time')->nullable()->after('ticket_price');
            $table->string('category')->nullable()->after('ride_type');
            $table->text('description')->nullable()->after('setup_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chakdoles', function (Blueprint $table) {
            $table->dropColumn(['image', 'waiting_time', 'category', 'description']);
        });
    }
};
