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
    Schema::create('counsellor_profiles', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->unique()
            ->constrained('users')
            ->cascadeOnDelete();

        $table->string('employee_number')->nullable()->unique();
        $table->string('phone')->nullable();
        $table->string('department')->nullable();
        $table->string('qualification')->nullable();
        $table->string('specialization')->nullable();
        $table->text('professional_bio')->nullable();

        $table->enum('approval_status', [
            'pending',
            'approved',
            'rejected'
        ])->default('pending');

        $table->foreignId('reviewed_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamp('reviewed_at')->nullable();
        $table->text('rejection_reason')->nullable();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('counsellor_profiles');
}

};
