<?php

declare(strict_types=1);

use App\Enums\FulfillmentTaskStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_campaign_packs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('niche_blueprint_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 32)->default('draft');
            $table->json('meta_ad_copy');
            $table->json('google_ad_copy');
            $table->json('creative_brief');
            $table->json('compliance_warnings')->nullable();
            $table->string('generated_by', 32)->default('blueprint');
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
        });

        Schema::create('tenant_assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 32);
            $table->string('label');
            $table->string('storage_path')->nullable();
            $table->string('external_url')->nullable();
            $table->boolean('is_approved_for_ads')->default(true);
            $table->timestamps();

            $table->index(['tenant_id', 'type']);
        });

        Schema::create('fulfillment_tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tenant_campaign_pack_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('task_type', 48);
            $table->string('title');
            $table->text('instructions');
            $table->json('checklist_state')->nullable();
            $table->string('status', 32)->default(FulfillmentTaskStatus::Todo->value);
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->string('deliverable_url')->nullable();
            $table->text('contractor_notes')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['assigned_to_user_id', 'status']);
            $table->index(['tenant_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fulfillment_tasks');
        Schema::dropIfExists('tenant_assets');
        Schema::dropIfExists('tenant_campaign_packs');
    }
};
