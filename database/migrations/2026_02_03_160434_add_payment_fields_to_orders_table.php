<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->default('cod')->after('status'); // cod|aba
            $table->string('payment_status')->default('unpaid')->after('payment_method'); // unpaid|paid
            $table->string('payment_reference')->nullable()->after('payment_status'); // txn id / note
            $table->string('payment_slip')->nullable()->after('payment_reference'); // image path
        });
    }

    public function down(): void {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_method','payment_status','payment_reference','payment_slip']);
        });
    }
};
