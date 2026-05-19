<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lucky_spin_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('reward_type');
            $table->string('reward_label');
            $table->unsignedInteger('points')->default(0);
            $table->unsignedTinyInteger('discount_percent')->nullable();
            $table->string('promo_code')->nullable()->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->string('promo_code')->nullable()->after('metode_pembayaran');
            $table->unsignedTinyInteger('promo_discount')->default(0)->after('promo_code');
            $table->foreignId('lucky_spin_reward_id')->nullable()->after('promo_discount')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('lucky_spin_reward_id');
            $table->dropColumn(['promo_code', 'promo_discount']);
        });

        Schema::dropIfExists('lucky_spin_rewards');
    }
};
