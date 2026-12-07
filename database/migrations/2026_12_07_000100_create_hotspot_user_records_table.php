<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotspot_user_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('username', 100)->unique();
            $table->string('profile_name', 100)->nullable();
            $table->string('limit_uptime', 50)->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->string('sync_status', 30)->default('pending');
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotspot_user_records');
    }
};
