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
        Schema::create('tbl_privilege', function (Blueprint $table) {
            $table->id();
            $table->string('email'); // Email from tbl_user_login
            $table->unsignedBigInteger('allowed_menu'); // ID from tbl_menu
            $table->enum('is_active', ['Y', 'N']); // is_active based on tbl_user_login
            $table->enum('view', ['Y', 'N']); // View permission
            $table->enum('edit', ['Y', 'N']); // Edit permission
            $table->enum('add', ['Y', 'N']); // Add permission
            $table->enum('delete', ['Y', 'N']); // Delete permission
            $table->timestamps();
            $table->foreign('email')->references('email')->on('tbl_user_login'); // Foreign key to tbl_user_login
            $table->foreign('allowed_menu')->references('id')->on('tbl_menu'); // Foreign key to tbl_menu
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_privilege');
    }
};
