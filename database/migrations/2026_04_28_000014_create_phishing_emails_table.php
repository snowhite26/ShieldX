<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phishing_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('phishing_campaigns')->cascadeOnDelete();
            $table->string('subject');
            $table->text('body');
            $table->string('sender_name');
            $table->string('sender_email');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phishing_emails');
    }
};
