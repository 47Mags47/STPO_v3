<?php

namespace Database\Seeders\Local;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocalSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(Administrate\CitySeeder::class);
        $this->call(Administrate\DivisionSeeder::class);
        $this->call(Administrate\BankSeeder::class);
        $this->call(Administrate\LawSeeder::class);
        $this->call(Administrate\PaymentSeeder::class);

        $this->call(Auth\SuperUserSeeder::class);
        $this->call(Auth\TestUserSeeder::class);

        $this->call(Base\ConfigSeeder::class);
        $this->call(Base\UserSeeder::class);

        $this->call(Base\ChatSeeder::class);
        $this->call(Base\ChatMessageSeeder::class);

        $this->call(Appeal\AppealSeeder::class);

        $this->call(Base\NotificationSeeder::class);

        $this->call(Payment\BankContractSeeder::class);
        $this->call(Payment\EventSeeder::class);
        $this->call(Payment\PaymentFileSeeder::class);
        $this->call(Payment\RecipientSeeder::class);

        $this->call(Veteran\DateSeeder::class);
        $this->call(Veteran\ReportSeeder::class);

        $this->call(Buh\Deceased\ReportSeeder::class);
        $this->call(Buh\Deceased\RecipientSeeder::class);

        $this->call(Telephone\GroupSeeder::class);
        $this->call(Telephone\ContactSeeder::class);
        $this->call(Telephone\PhoneSeeder::class);
    }
}
