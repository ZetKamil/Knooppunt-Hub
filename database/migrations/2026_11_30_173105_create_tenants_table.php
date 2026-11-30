<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            // API Key stored as indexed prefix + SHA-256 hash (64 hex chars), never plaintext
            $table->string('api_key_prefix', 16)->index();
            $table->string('api_key_hash', 64)->unique();

            $table->string('logo_path')->nullable();
            $table->string('meta_ad_account_id')->nullable();
            $table->string('fb_page_id')->nullable();
            $table->string('ga4_property_id')->nullable();

            $table->string('notification_email')->nullable();
            $table->string('notification_phone')->nullable();
            $table->string('telegram_chat_id')->nullable();

            $table->json('werkenbij_config')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
