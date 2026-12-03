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
       Schema::create('placement_applications', function (Blueprint $table) {
    $table->id();

    $table->foreignId('placement_opportunity_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('student_profile_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('cv_document_id')
        ->nullable()
        ->constrained()
        ->nullOnDelete();

    $table->text('cover_letter')->nullable();

    $table->enum('status', [
        'submitted',
        'under_review',
        'shortlisted',
        'interview',
        'offered',
        'accepted',
        'rejected',
        'withdrawn'
    ])->default('submitted');

    $table->text('company_feedback')->nullable();
    $table->timestamp('reviewed_at')->nullable();
    $table->timestamps();

    $table->unique(
        ['placement_opportunity_id', 'student_profile_id'],
        'unique_student_opportunity_application'
    );

    $table->index(['status', 'created_at']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('placement_applications');
    }
};
