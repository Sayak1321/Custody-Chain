<?php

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
        Schema::create('custody_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sample_id')->constrained('samples');
            $table->enum('event_type', ['created', 'transferred', 'status_changed', 'archived']);
            $table->foreignId('from_user_id')->nullable()->constrained('users');
            $table->foreignId('to_user_id')->constrained('users');
            $table->text('notes')->nullable();
            $table->string('previous_hash',64)->nullable();
            $table->string('current_hash',64);
            $table->timestamp('created_at')->useCurrent();
        });

       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custody_events');
    }
};
