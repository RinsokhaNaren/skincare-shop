<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('usd_to_khr_rate', 10, 2)->default(4100);
            $table->timestamps();
        });

        // carry over the rate an admin may have already configured on the
        // old seo_settings row before that table is dropped
        $rate = Schema::hasTable('seo_settings')
            ? DB::table('seo_settings')->value('usd_to_khr_rate')
            : null;

        DB::table('settings')->insert([
            'usd_to_khr_rate' => $rate ?? 4100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
