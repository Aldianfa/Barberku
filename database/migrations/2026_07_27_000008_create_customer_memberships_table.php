<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('membership_package_id')->constrained('membership_packages')->onDelete('cascade');
            $table->date('purchase_date');
            $table->date('expired_date');
            $table->integer('remaining_visit');
            $table->string('status'); // membership_status cast to App\Enums\MembershipStatus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_memberships');
    }
};
