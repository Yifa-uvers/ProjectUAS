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
        Schema::create('tbl_region', function (Blueprint $table) {
            $table->id();
            $table->string('email'); // Email from tbl_user_login
            $table->enum('allowed_site', ['Batam', 'Jakarta']); // Allowed site as enum Batam or Jakarta
            $table->integer('allowed_db'); // Allowed database as integer
            $table->timestamps();
            $table->foreign('email')->references('email')->on('tbl_user_login'); // Foreign key to tbl_user_login
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_region');
    }
};
