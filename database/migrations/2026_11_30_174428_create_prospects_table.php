<?php

declare(strict_types=1);

use App\Enums\ProspectStatus;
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
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            $table->string('google_place_id')->nullable()->unique();
            $table->string('source')->default('vdab_kbo');
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('city')->nullable();
            $table->string('owner_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website_url')->nullable();
            $table->string('vdab_vacancy_url')->nullable();
            $table->string('status')->default(ProspectStatus::New->value)->index();
            $table->text('ai_audit_summary')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamp('next_follow_up_at')->nullable()->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};
