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
            $table->unsignedBigInteger('create_by')->change();
            $table->foreign('create_by')->references('id')->on('members')->onDelete('cascade');
            $table->unsignedBigInteger('update_by')->nullable()->change();
            $table->foreign('update_by')->references('id')->on('members')->onDelete('cascade');
            $table->string('image_path')->after('content');
            $table->json('image_attachment')->after('image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropForeign(['create_by']);
            $table->dropForeign(['update_by']);
            $table->unsignedBigInteger('create_by')->change();
            $table->unsignedBigInteger('update_by')->change();
        });
    }
};
