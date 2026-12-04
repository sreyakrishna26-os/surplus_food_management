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
        Schema::table('tbl_foods', function (Blueprint $table) {

            // Remove the foreign key first
            $table->dropForeign(['sid']);

            // Then remove the sid column
            $table->dropColumn('sid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_foods', function (Blueprint $table) {

            $table->unsignedBigInteger('sid')->nullable();

            $table->foreign('sid')
                ->references('sid')
                ->on('subcategories')
                ->onDelete('cascade');
        });
    }
};