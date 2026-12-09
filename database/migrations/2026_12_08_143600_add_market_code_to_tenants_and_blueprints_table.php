<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('niche_blueprints', function (Blueprint $table): void {
            $table->string('market_code', 8)->default('BE')->after('slug')->index();
        });

        Schema::table('tenants', function (Blueprint $table): void {
            $table->string('market_code', 8)->default('BE')->after('slug')->index();
        });
    }

    public function down(): void
    {
        Schema::table('niche_blueprints', function (Blueprint $table): void {
            $table->dropIndex(['market_code']);
            $table->dropColumn('market_code');
        });

        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropIndex(['market_code']);
            $table->dropColumn('market_code');
        });
    }
};
