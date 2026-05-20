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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->date('date_of_birth');
            $table->string('phone_number');
            $table->string('email')->unique();
            $table->text('address')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->enum('blood_type', [
                'A_POSITIVE', 'A_NEGATIVE',
                'B_POSITIVE', 'B_NEGATIVE',
                'AB_POSITIVE', 'AB_NEGATIVE',
                'O_POSITIVE', 'O_NEGATIVE',
            ]);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->softDeletes();
            $table->timestamps();

            // Indexes (required in assessment)
            $table->index('deleted_at');
            $table->index('blood_type');
            $table->index('phone_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
