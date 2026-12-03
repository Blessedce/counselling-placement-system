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
    Schema::create('company_profiles', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->unique()
            ->constrained('users')
            ->cascadeOnDelete();

        $table->string('company_name');
        $table->string('registration_number')->nullable()->unique();
        $table->string('industry')->nullable();
        $table->string('contact_person');
        $table->string('phone');
        $table->string('website')->nullable();
        $table->text('address')->nullable();

        $table->enum('verification_status', [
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
    Schema::dropIfExists('company_profiles');
}

};
