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
        Schema::table('=users', function (Blueprint $table) {
            $table->string('photo')->nullable();
            $table->string('address')->nullable();
            $table->enum('role', ['admin', 'volunteer', 'user'])->default('user');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('=users', function (Blueprint $table) {
            $table->dropColumn(['photo', 'address', 'role']);
            $table->dropSoftDeletes();
        });
    }
};
