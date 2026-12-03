<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0351_record', function (Blueprint $table) {
            $table->id();
            $table->string('student_code');
            $table->string('course_name');
            $table->decimal('fee_balance', 12, 2)->default(0);
            $table->string('handler_name');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0351_record');
    }
};
