<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Base\User;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('christmas__trees', function (Blueprint $table) {
            $table->id();

            $table->date('started_at');
            $table->date('ended_at');

            $table->timestamps();
        });

        Schema::create('christmas__tree_decorations', function (Blueprint $table) {
            $table->id();

            $table->string('decoration');
            $table->string('position');

            $table->foreignId('tree_id')->constrained('christmas__trees')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained(User::getTableName())->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('christmas__tree_decorations');
        Schema::dropIfExists('christmas__trees');
    }
};
