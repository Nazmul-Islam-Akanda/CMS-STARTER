<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->text('alt_text')->nullable()->after('mime_type');
            $table->string('title')->nullable()->after('mime_type');
            $table->text('caption')->nullable()->after('alt_text');
            $table->text('description')->nullable()->after('caption');
            $table->unsignedInteger('width')->nullable()->after('description');
            $table->unsignedInteger('height')->nullable()->after('width');
        });

        Schema::table('media', function (Blueprint $table) {
            $table->index(['name', 'file_name']);
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropIndex(['name', 'file_name']);
            $table->dropColumn(['title', 'alt_text', 'caption', 'description', 'width', 'height']);
        });
    }
};
