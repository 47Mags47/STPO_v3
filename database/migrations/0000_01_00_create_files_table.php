<?php

use App\Models\Base\File;
use App\Models\Base\FileStatus;
use App\Models\Base\UploadFile;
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
        Schema::create('base__file_statuses', function (Blueprint $table) {
            $table->id();

            $table->string('code');
            $table->string('name');
        });

        Schema::create('base__files', function (Blueprint $table) {
            $table->id();

            $table->string('disk')->default('public');
            $table->string('path');
            $table->string('name');
            $table->string('origin_name');

            $table->foreignId('status_id')->constrained(FileStatus::getTableName());

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('base__file_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_id')
                ->constrained(File::getTableName())
                ->cascadeOnDelete();
            $table->string('error');
        });

        Schema::create('base__file_uploads', function (Blueprint $table) {
            $table->id();

            $table->foreignId('file_id')->constrained(File::getTableName())
                ->cascadeOnDelete();
            $table->integer('totalChunks');

            $table->timestamps();
        });

        Schema::create('base__file_upload_chunks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('file_id')->constrained(File::getTableName())
                ->cascadeOnDelete();

            $table->foreignId('upload_file_id')->constrained(UploadFile::getTableName());
            $table->boolean('uploaded')->default(false);
            $table->integer('npp');

            $table->timestamps();
        });

        Schema::create('base__file_parts', function (Blueprint $table) {
            $table->id();

            $table->integer('npp');
            $table->foreignId('file_id')->constrained(File::getTableName())->cascadeOnDelete();
            $table->foreignId('parent_id')->constrained(File::getTableName())->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base__file_parts');
        Schema::dropIfExists('base__file_upload_chunks');
        Schema::dropIfExists('base__file_uploads');
        Schema::dropIfExists('base__file_errors');
        Schema::dropIfExists('base__files');
        Schema::dropIfExists('base__file_statuses');
    }
};
