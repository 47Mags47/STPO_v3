<?php

use App\Models\Base\User;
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
        Schema::create('base__user_table_params', function (Blueprint $table) {
            $table->id();

            $table->string('model');

            $table->foreignId('user_id')
                ->constrained(User::getTableName())
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->boolean('is_http');
            $table->json('filters')->nullable();
            $table->json('sort')->nullable();

            $table->integer('page');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base__user_table_params');
    }
};
