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
    Schema::create('simulation_events', function (Blueprint $table) {
        $table->id();
        $table->string('participant_id')->index();
        $table->string('event_type');
        $table->timestamp('occurred_at')->useCurrent();
        $table->timestamps();

        $table->index(['participant_id', 'event_type']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulation_events');
    }
};
