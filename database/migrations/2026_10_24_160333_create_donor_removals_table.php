
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_donor_removals', function (Blueprint $table) {
            $table->id('removal_id');
            $table->unsignedBigInteger('donor_id');
            $table->unsignedBigInteger('admin_login_id');
            $table->string('reason', 150);
            $table->text('explanation');
            $table->timestamp('removed_at')->useCurrent();
            $table->timestamps();

            $table->index('donor_id');
            $table->index('admin_login_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_donor_removals');
    }
};
