<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checkouts', function (Blueprint $table) {
            $table->string('order_code')->unique()->after('user_id');
            $table->string('payment_method')->nullable()->change();
            $table->string('status')->default('pending')->change();
            $table->dateTime('paid_date')->nullable()->after('status');
            $table->string('snap_token')->nullable()->after('paid_date');
        });
    }

    public function down(): void
    {
        Schema::table('checkouts', function (Blueprint $table) {
            $table->dropColumn(['order_code', 'paid_date', 'snap_token']);
            $table->enum('payment_method', ['Free', 'Virtual_Account', 'QRIS'])->change();
            $table->enum('status', ['Pending', 'Done'])->change();
        });
    }
};
