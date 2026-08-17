<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('commission_type')->default('percentage'); // percentage / flat
            $table->decimal('commission_value', 15, 2)->default(0);
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->foreignId('barber_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->decimal('commission_earned', 15, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['commission_type', 'commission_value']);
        });

        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropForeign(['sale_items_barber_id_foreign']);
            $table->dropColumn(['barber_id', 'commission_earned']);
        });
    }
};
