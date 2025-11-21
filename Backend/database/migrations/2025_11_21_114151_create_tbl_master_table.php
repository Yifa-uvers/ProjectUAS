<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_master', function (Blueprint $table) {
            $table->id();
            $table->string('email'); // Email from tbl_user_login
            $table->string('title'); // Judul/nama master data
            $table->text('description')->nullable(); // Deskripsi
            $table->timestamps();
            $table->foreign('email')->references('email')->on('tbl_user_login')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_master');
    }
};
