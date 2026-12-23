<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->string('signature_path')->nullable()->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('permits', fn (Blueprint $table) => $table->dropColumn('signature_path'));
    }
};
