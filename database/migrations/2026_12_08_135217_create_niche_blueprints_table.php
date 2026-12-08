<?php

declare(strict_types=1);

use App\Enums\CampaignType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niche_blueprints', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 64)->unique();
            $table->string('name');
            $table->json('industry_keywords');
            $table->string('campaign_type')->default(CampaignType::Recruitment->value);
            $table->unsignedInteger('default_hourly_wage_cents')->default(1850);
            $table->unsignedSmallInteger('default_interim_coeff_bps')->default(210);
            $table->unsignedBigInteger('default_interim_saving_cents')->default(210_000);
            $table->json('werkenbij_template');
            $table->json('ad_pack_template');
            $table->json('followup_template');
            $table->json('checklist_template');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niche_blueprints');
    }
};
