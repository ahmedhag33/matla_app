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
        Schema::table('news', function (Blueprint $table) {
            $table->string('image_path')->nullable()->change();
            $table->json('image_attachment')->nullable()->change();
            $table->renameColumn('create_by', 'created_by');
            $table->renameColumn('update_by', 'updated_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn('image_attachment');
            $table->dropColumn('image_path');
            $table->renameColumn('created_by', 'create_by');
            $table->renameColumn('updated_by', 'update_by');
        });
    }
};
