<?php

declare(strict_types=1);

use App\Enums\LeadStatus;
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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();

            $table->string('source');
            $table->string('external_lead_id')->nullable()->unique();

            $table->string('full_name');
            $table->string('phone');
            $table->string('email')->nullable();

            $table->unsignedBigInteger('estimated_value_cents')->default(0);
            $table->json('extra_data')->nullable();
            $table->string('status')->default(LeadStatus::New->value);

            $table->timestamp('gdpr_consented_at');
            $table->boolean('gdpr_talent_pool_consent')->default(false);
            $table->boolean('whatsapp_opt_in')->default(false);
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();

            $table->timestamps();

            $table->index(['tenant_id', 'status', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
