<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A lecture video sent to the school server in small pieces, then
        // forwarded to VdoCipher in the background.
        Schema::create('video_uploads', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->morphs('uploader'); // the admin or teacher who uploads it
            $table->string('fingerprint', 64); // same file picked again = resume
            $table->string('file_name');
            $table->unsignedBigInteger('file_size');
            $table->unsignedBigInteger('received_bytes')->default(0);
            $table->unsignedInteger('chunk_size');
            $table->string('title');
            $table->string('status', 20)->default('receiving');
            $table->string('video_id', 64)->nullable();
            // VdoCipher's signed upload form for this video (encrypted).
            $table->text('upload_credentials')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            $table->index(['uploader_type', 'uploader_id', 'fingerprint']);
            $table->index('video_id');
            $table->index(['status', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_uploads');
    }
};
