<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->string('video_type', 20)->nullable()->after('photo');
            $table->string('video_id', 64)->nullable()->after('video_type');
            $table->string('video_url', 500)->nullable()->after('video_id');
        });
    }

    public function down(): void
    {
        Schema::table('lectures', function (Blueprint $table) {
            $table->dropColumn(['video_type', 'video_id', 'video_url']);
        });
    }
};
