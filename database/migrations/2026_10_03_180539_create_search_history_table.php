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
    Schema::create('search_history', function (Blueprint $table) {
        $table->bigIncrements('search_id');

        $table->unsignedBigInteger('buyer_id');

        $table->string('search_keyword');

        $table->timestamp('search_date')->useCurrent();

        $table->timestamps();

        $table->foreign('buyer_id')
              ->references('buyer_id')
              ->on('tbl_buyers')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('search_history');
    }
};
