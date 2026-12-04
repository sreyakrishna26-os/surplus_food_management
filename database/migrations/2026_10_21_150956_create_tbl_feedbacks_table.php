<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_feedback', function (Blueprint $table) {
            $table->bigIncrements('feedback_id');

            $table->unsignedBigInteger('request_id')->unique();
            $table->unsignedBigInteger('buyer_id');

            $table->tinyInteger('rating');
            $table->string('freshness_rating', 20);
            $table->string('quality_rating', 20);
            $table->string('packaging_rating', 20);

            $table->text('comments')->nullable();
            $table->timestamp('feedback_date')->useCurrent();

            $table->timestamps();

            $table->index('buyer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_feedback');
    }
};