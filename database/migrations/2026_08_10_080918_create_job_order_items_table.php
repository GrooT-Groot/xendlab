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
        Schema::create('job_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('test_parameter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tested_by')->nullable()->constrained('users');
            $table->string('lab_reference_number')->nullable();
            $table->string('sample_description');
            $table->decimal('price', 6, 2)->nullable();
            $table->string('status')->default('pending');
            $table->string('reason')->nullable();
            $table->text('result')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_order_items');
    }
};
