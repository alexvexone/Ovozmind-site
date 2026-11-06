<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_leads', function (Blueprint $table) {
            $table->id();
            $table->uuid('submission_key')->unique();
            $table->char('deduplication_key', 64)->unique();
            $table->string('name', 120);
            $table->string('company', 180);
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('position', 120)->nullable();
            $table->string('company_type', 120)->nullable();
            $table->unsignedInteger('operators_count')->nullable();
            $table->text('message')->nullable();
            $table->string('scenario', 120)->nullable();
            $table->string('locale', 5);
            $table->string('source_page', 180);
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 100)->nullable();
            $table->string('status', 30)->default('new')->index();
            $table->string('notification_status', 30)->default('pending');
            $table->timestamp('consent_accepted_at');
            $table->string('consent_policy_version', 80);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_leads');
    }
};
