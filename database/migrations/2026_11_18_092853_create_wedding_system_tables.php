<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telegram_users', function (Blueprint $table) {
            $table->id();
            $table->string('telegram_id')->unique();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('language_code', 10)->nullable();
            $table->string('photo_url')->nullable();
            $table->string('role')->default('guest');
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });

        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_user_id')
                ->nullable()->constrained('telegram_users')->nullOnDelete();
            $table->string('full_name');
            $table->string('phone', 30)->nullable();
            $table->string('guest_side')->nullable();
            $table->unsignedSmallInteger('guest_count')->default(1);
            $table->string('table_number')->nullable();
            $table->string('invitation_code')->nullable()->unique();
            $table->string('rsvp_status')->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });

        Schema::create('wedding_events', function (Blueprint $table) {
            $table->id();
            $table->string('title_km');
            $table->string('title_en')->nullable();
            $table->text('description_km')->nullable();
            $table->text('description_en')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('wedding_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique();
            $table->longText('setting_value')->nullable();
            $table->string('group_name')->default('general');
            $table->boolean('is_public')->default(true);
            $table->timestamps();
        });

        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_user_id')
                ->nullable()->constrained('telegram_users')->nullOnDelete();
            $table->foreignId('guest_id')
                ->nullable()->constrained('guests')->nullOnDelete();
            $table->string('file_path');
            $table->string('caption')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('photo_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('photo_id')
                ->constrained('photos')->cascadeOnDelete();
            $table->foreignId('reviewer_telegram_user_id')
                ->nullable()->constrained('telegram_users')->nullOnDelete();
            $table->string('action');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photo_approvals');
        Schema::dropIfExists('photos');
        Schema::dropIfExists('wedding_settings');
        Schema::dropIfExists('wedding_events');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('telegram_users');
    }
};
