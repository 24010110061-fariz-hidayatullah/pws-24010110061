<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->foreignId('province_id')
                ->after('id')
                ->constrained('provinces');

            $table->string('code', 10)
                ->unique()
                ->after('province_id');

            $table->string('name', 100)
                ->after('code');

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('cities', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropUnique(['code']);
            $table->dropForeign(['province_id']);
            $table->dropColumn(['province_id', 'code', 'name']);
        });
    }
};