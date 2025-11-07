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
        Schema::create('tbl_user_login', function (Blueprint $table) {
            $table->id();
            $table->string('username'); // Username field as string
            $table->string('pc_name'); // PC name field as string
            $table->enum('is_active', ['Y', 'N']); // is_active as enum Y or N
            $table->enum('level', ['User', 'Admin']); // level as enum User or Admin
            $table->string('email')->unique(); // Email field as string, unique for foreign key
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_user_login');
    }
};
