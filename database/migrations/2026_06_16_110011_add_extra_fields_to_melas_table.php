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
        Schema::table('melas', function (Blueprint $table) {
            $table->string('organizer_name')->nullable()->after('location');
            $table->string('contact_number')->nullable()->after('organizer_name');
            $table->text('description')->nullable()->after('contact_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('melas', function (Blueprint $table) {
            $table->dropColumn(['organizer_name', 'contact_number', 'description']);
        });
    }
};
