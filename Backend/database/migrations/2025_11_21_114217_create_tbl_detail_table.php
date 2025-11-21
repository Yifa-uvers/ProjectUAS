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
        Schema::create('tbl_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_id')->constrained('tbl_master')->onDelete('cascade');
            $table->string('item_name'); // Nama item
            $table->enum('site', ['Batam', 'Jakarta']); // Site dari business unit
            $table->string('value'); // Nilai/informasi item
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_detail');
    }
};
