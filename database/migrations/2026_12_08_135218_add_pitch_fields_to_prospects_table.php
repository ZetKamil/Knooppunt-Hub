<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prospects', function (Blueprint $table): void {
            $table->foreignId('niche_blueprint_id')
                ->nullable()
                ->after('source')
                ->constrained('niche_blueprints')
                ->nullOnDelete();
            $table->foreignId('converted_tenant_id')
                ->nullable()
                ->after('niche_blueprint_id')
                ->constrained('tenants')
                ->nullOnDelete();
            $table->string('pitch_token', 64)->nullable()->unique()->after('status');
            $table->json('pitch_config')->nullable()->after('pitch_token');
            $table->timestamp('pitch_expires_at')->nullable()->after('pitch_config');
        });
    }

    public function down(): void
    {
        Schema::table('prospects', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('niche_blueprint_id');
            $table->dropConstrainedForeignId('converted_tenant_id');
            $table->dropUnique(['pitch_token']);
            $table->dropColumn(['pitch_token', 'pitch_config', 'pitch_expires_at']);
        });
    }
};
