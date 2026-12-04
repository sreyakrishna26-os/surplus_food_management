
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_payments', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->decimal('admin_commission', 8, 2)->nullable();
            $table->decimal('donor_amount', 8, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tbl_payments', function (Blueprint $table) {
            $table->dropColumn([
                'commission_rate',
                'admin_commission',
                'donor_amount',
            ]);
        });
    }
};
