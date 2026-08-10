<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('character_detail_fields', function (Blueprint $table) {
            $table->string('type')->default('text')->after('name');
            $table->json('options')->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('character_detail_fields', function (Blueprint $table) {
            $table->dropColumn(['type', 'options']);
        });
    }
};
