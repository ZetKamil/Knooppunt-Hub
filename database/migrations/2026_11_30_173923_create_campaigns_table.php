<?php

declare(strict_types=1);

use App\Enums\CampaignStatus;
use App\Enums\CampaignType;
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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('meta_campaign_id')->nullable()->index();
            $table->string('name');
            $table->string('type')->default(CampaignType::Recruitment->value);
            $table->string('status')->default(CampaignStatus::Draft->value);
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
