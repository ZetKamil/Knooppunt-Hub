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
        Schema::create('report_schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_enabled')->default(true);
            $table->json('days_of_week');
            $table->unsignedTinyInteger('send_hour')->default(8);
            $table->json('recipients');
            $table->json('sections');
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamps();

            // One schedule configuration per tenant, indexed for fast hourly cron filtering.
            $table->unique('tenant_id');
            $table->index(['is_enabled', 'send_hour']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_schedules');
    }
};
