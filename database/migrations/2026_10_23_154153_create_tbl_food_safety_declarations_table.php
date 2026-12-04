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
    Schema::create('tbl_food_safety_declarations', function (Blueprint $table) {
        $table->bigIncrements('declaration_id');
        $table->unsignedBigInteger('food_id');
        $table->unsignedBigInteger('donor_id');
        $table->string('policy_version', 20)->default('1.0');
        $table->dateTime('accepted_at');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('tbl_food_safety_declarations');
}
};
