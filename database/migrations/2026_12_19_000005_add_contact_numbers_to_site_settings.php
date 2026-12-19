<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('phone_name')->nullable()->after('phone');
            $table->string('phone_secondary')->nullable()->after('phone_name');
            $table->string('phone_secondary_name')->nullable()->after('phone_secondary');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['phone_name', 'phone_secondary', 'phone_secondary_name']);
        });
    }
};
