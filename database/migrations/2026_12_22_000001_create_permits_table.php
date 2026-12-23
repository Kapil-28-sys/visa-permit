<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('permit_number')->unique();
            $table->string('holder_name', 180);
            $table->string('nationality', 100);
            $table->string('passport_number', 80);
            $table->string('passport_country', 100);
            $table->date('passport_issue_date');
            $table->string('occupation', 160);
            $table->string('employer', 180);
            $table->string('employment_duration', 80);
            $table->date('valid_from');
            $table->date('valid_to');
            $table->decimal('payment_amount', 10, 2);
            $table->string('receipt_number', 80);
            $table->date('payment_date');
            $table->string('photo_path');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('permits'); }
};
