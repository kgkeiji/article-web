<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['cms_home', 'cms_about', 'cms_contact'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropUnique(['section']);
                $table->boolean('is_active')->default(true);
            });
        }
    }

    public function down(): void
    {
        foreach (['cms_home', 'cms_about', 'cms_contact'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unique('section');
                $table->dropColumn('is_active');
            });
        }
    }
};
