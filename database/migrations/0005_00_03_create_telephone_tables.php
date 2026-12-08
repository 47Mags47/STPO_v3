<?php

use App\Models\Base\User;
use App\Models\Telephone\Contact;
use App\Models\Telephone\Group;
use App\Models\Telephone\PhoneType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('telephone__groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained(Group::getTableName());
            $table->timestamps();
        });

        Schema::create('telephone__group_pivot_admin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained(Group::getTableName());
            $table->foreignId('user_id')->constrained(User::getTableName());
            $table->foreignId('division_id')->constrained('administrate__divisions');
            $table->timestamps();
        });

        Schema::create('telephone__contacts', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->timestamps();
        });

        Schema::create('telephone__contact_pivot_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained(Group::getTableName());
            $table->foreignId('contact_id')->constrained(Contact::getTableName());
            $table->timestamps();
        });

        Schema::create('telephone__phone_types', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('telephone__phones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained(Contact::getTableName());
            $table->foreignId('type_id')->constrained(PhoneType::getTableName());
            $table->string('number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telephone__phones');
        Schema::dropIfExists('telephone__phone_types');
        Schema::dropIfExists('telephone__contact_pivot_group');
        Schema::dropIfExists('telephone__contacts');
        Schema::dropIfExists('telephone__group_pivot_admin');
        Schema::dropIfExists('telephone__groups');
    }
};
