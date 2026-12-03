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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('student_profile_id')
            ->constrained('student_profiles')
            ->cascadeOnDelete();

        $table->foreignId('counsellor_profile_id')
            ->nullable()
            ->constrained('counsellor_profiles')
            ->nullOnDelete();

        $table->dateTime('scheduled_at');
        $table->unsignedSmallInteger('duration_minutes')->default(30);

        $table->enum('meeting_type', [
            'in_person',
            'online'
        ])->default('in_person');

        $table->string('meeting_platform')->nullable();
        $table->text('meeting_link')->nullable();
        $table->string('location')->nullable();

        $table->text('student_message')->nullable();
        $table->text('counsellor_notes')->nullable();

        $table->enum('status', [
            'pending',
            'approved',
            'declined',
            'cancelled',
            'completed',
            'no_show'
        ])->default('pending');

        $table->text('response_message')->nullable();
        $table->timestamp('responded_at')->nullable();
        $table->timestamp('cancelled_at')->nullable();
        $table->timestamp('completed_at')->nullable();

        $table->timestamps();

        $table->index(['status', 'scheduled_at']);
        $table->index(['counsellor_profile_id', 'scheduled_at']);
    });
}

public function down(): void
{
    Schema::dropIfExists('appointments');
}

};
