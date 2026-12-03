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
        Schema::create('placement_opportunities', function (Blueprint $table) {
    $table->id();

    $table->foreignId('company_profile_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('created_by')
        ->nullable()
        ->constrained('users')
        ->nullOnDelete();

    $table->string('title');
    $table->string('industry')->nullable();
    $table->text('description');
    $table->text('responsibilities')->nullable();
    $table->text('requirements')->nullable();

    $table->string('location')->nullable();
    $table->enum('work_type', [
        'on_site',
        'remote',
        'hybrid'
    ])->default('on_site');

    $table->enum('employment_type', [
        'internship',
        'attachment',
        'graduate_trainee',
        'full_time',
        'part_time',
        'volunteer'
    ])->default('internship');

    $table->unsignedSmallInteger('number_of_positions')->default(1);
    $table->string('salary_range')->nullable();

    $table->date('application_deadline')->nullable();

    $table->enum('status', [
        'draft',
        'open',
        'closed',
        'filled'
    ])->default('draft');

    $table->timestamp('published_at')->nullable();

    $table->timestamps();

    $table->index(['status', 'application_deadline']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placement_opportunities');
    }
};
