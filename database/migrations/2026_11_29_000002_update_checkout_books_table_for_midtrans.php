<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('checkout_books', function (Blueprint $table) {
            $table->foreignId('subscription_package_id')
                ->nullable()
                ->after('book_id')
                ->constrained('subscription_packages')
                ->nullOnDelete();
            $table->integer('price')->default(0)->after('subscription_package_id');
            $table->integer('total_book')->default(1)->change();
        });
    }

    public function down(): void
    {
        Schema::table('checkout_books', function (Blueprint $table) {
            $table->dropForeign(['subscription_package_id']);
            $table->dropColumn(['subscription_package_id', 'price']);
            $table->integer('total_book')->change();
        });
    }
};
