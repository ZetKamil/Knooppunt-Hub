<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->foreignId('niche_blueprint_id')
                ->nullable()
                ->after('slug')
                ->constrained('niche_blueprints')
                ->nullOnDelete();
            $table->json('custom_values')->nullable()->after('werkenbij_config');
            $table->timestamp('onboarding_completed_at')->nullable()->after('is_active');
        });

        Schema::table('campaigns', function (Blueprint $table): void {
            $table->string('target_city')->nullable()->after('platform');
            $table->unsignedSmallInteger('target_radius_km')->default(20)->after('target_city');
            $table->string('special_ad_category', 32)->nullable()->after('target_radius_km');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('contractor_specialty', 64)->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('contractor_specialty');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('niche_blueprint_id');
            $table->dropColumn(['custom_values', 'onboarding_completed_at']);
        });

        Schema::table('campaigns', function (Blueprint $table): void {
            $table->dropColumn(['target_city', 'target_radius_km', 'special_ad_category']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['contractor_specialty', 'is_active']);
        });
    }
};
