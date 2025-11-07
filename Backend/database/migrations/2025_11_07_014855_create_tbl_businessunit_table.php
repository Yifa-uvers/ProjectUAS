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
        Schema::create('tbl_businessunit', function (Blueprint $table) {
            $table->id();
            $table->enum('site', ['Batam', 'Jakarta']); // Site as enum Batam or Jakarta
            $table->enum('default_is_active', ['T', 'F']); // default_is_active as enum T or F
            $table->string('email'); // Email from tbl_user_login
            $table->timestamps();
            $table->foreign('email')->references('email')->on('tbl_user_login'); // Foreign key to tbl_user_login
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_businessunit');
    }
};
