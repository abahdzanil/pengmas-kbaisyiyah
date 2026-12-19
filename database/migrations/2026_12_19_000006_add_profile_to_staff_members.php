<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff_members', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('role');
            $table->string('joined_year', 4)->nullable()->after('bio');
        });

        Schema::create('staff_trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_member_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('year', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_trainings');
        Schema::table('staff_members', function (Blueprint $table) {
            $table->dropColumn(['bio', 'joined_year']);
        });
    }
};
