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
    Schema::create('cv_documents', function (Blueprint $table) {
        $table->id();

        $table->foreignId('student_profile_id')
            ->constrained('student_profiles')
            ->cascadeOnDelete();

        $table->foreignId('uploaded_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->string('original_filename');
        $table->string('stored_filename')->unique();
        $table->string('file_path');
        $table->string('mime_type');
        $table->unsignedBigInteger('file_size');

        $table->boolean('is_current')->default(true);

        $table->enum('status', [
            'current',
            'replaced'
        ])->default('current');

        $table->timestamp('uploaded_at');

        $table->timestamps();

        $table->index(['student_profile_id', 'is_current']);
    });
}

public function down(): void
{
    Schema::dropIfExists('cv_documents');
}

};
