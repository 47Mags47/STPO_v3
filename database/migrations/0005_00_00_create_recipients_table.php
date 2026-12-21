<?php

use App\Models\Buh\Deceased\Report;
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
        Schema::create('buh__deceased__reports', function (Blueprint $table) {
            $table->id();

            $table->string('number');
            $table->date('in_date');

            $table->timestamps();
        });

        Schema::create('buh__deceased__recipients', function (Blueprint $table) {
            $table->id();

            $table->string('deceased_last_name');
            $table->string('deceased_first_name');
            $table->string('deceased_middle_name');

            $table->string('famaly_member_last_name');
            $table->string('famaly_member_first_name');
            $table->string('famaly_member_middle_name');

            $table->string('recipient_last_name');
            $table->string('recipient_first_name');
            $table->string('recipient_middle_name');

            $table->boolean('is_recipient');

            $table->string('account');
            $table->float('summ', 2);

            $table->foreignId('report_id')
                ->constrained(Report::getTableName())
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipients');
    }
};
