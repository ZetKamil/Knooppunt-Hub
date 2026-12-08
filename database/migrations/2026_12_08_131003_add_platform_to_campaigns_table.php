<?php

declare(strict_types=1);

use App\Enums\AdPlatform;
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
        Schema::table('campaigns', function (Blueprint $table): void {
            $table->string('platform', 32)
                ->default(AdPlatform::Meta->value)
                ->after('name');

            $table->index(['tenant_id', 'platform']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table): void {
            $table->dropIndex(['tenant_id', 'platform']);
            $table->dropColumn('platform');
        });
    }
};
