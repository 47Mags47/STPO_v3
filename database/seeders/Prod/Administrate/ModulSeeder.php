<?php

namespace Database\Seeders\Prod\Administrate;

use App\Models\Administrate\Modul;
use App\Models\Administrate\ModulGroup;
use App\Models\Auth\Permission;
use Illuminate\Database\Seeder;

class ModulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ### Administrate
        ##################################################
        // Divisions
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Города',
            'route_name'    => 'administrate.cities.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('city_administrate'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Организации',
            'route_name'    => 'administrate.divisions.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('division_administrate'));

        // Banks
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Банки',
            'route_name'    => 'administrate.banks.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('banks_administrate'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Виды финансирования',
            'route_name'    => 'administrate.financing-types.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('financing_types_administrate'));

        // Payments
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Выплаты',
            'route_name'    => 'administrate.payments.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('payments_administrate'));

        // Laws
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Законы',
            'route_name'    => 'administrate.laws.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('laws_administrate'));

        // Templates
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Шаблоны',
            'route_name'    => 'administrate.templates.index',
            'group_id'      => ModulGroup::byCode('administrate')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('template_administrate'));

        ### FSD
        ##################################################
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Запросы СФР',
            'route_name'    => 'sfr.fsd.sfr-files.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Категории проезда',
            'route_name'    => 'sfr.fsd.transit-categories.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Категории СФР',
            'route_name'    => 'sfr.fsd.sfr-payment-categories.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Категории АСП',
            'route_name'    => 'sfr.fsd.asp-payment-categories.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Файлы проезда',
            'route_name'    => 'sfr.fsd.transit-files.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Эквиваленты по проезду',
            'route_name'    => 'sfr.fsd.transit-equivalents.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Файлы выплат',
            'route_name'    => 'sfr.fsd.payment-files.index',
            'group_id'      => ModulGroup::byCode('FSD_reestrs')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('FSD_worker'));
        $modul->permissions()->attach(Permission::byCode('FSD_administrator'));

        ### Payments
        ##################################################
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Договора с банками',
            'route_name'    => 'payment.bank-contracts.index',
            'group_id'      => ModulGroup::byCode('payments')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('payment_admin'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Календарь выплат',
            'route_name'    => 'payment.events.index',
            'group_id'      => ModulGroup::byCode('payments')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('payment_worker'));
        $modul->permissions()->attach(Permission::byCode('payment_admin'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Файлы на выплату',
            'route_name'    => 'payment.payment-files.index',
            'group_id'      => ModulGroup::byCode('payments')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('payment_worker'));
        $modul->permissions()->attach(Permission::byCode('payment_admin'));

        ### Appeal
        ##################################################
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Темы',
            'route_name'    => 'appeal.themes.index',
            'group_id'      => ModulGroup::byCode('appeals')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('appeal_theme'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Категории тем',
            'route_name'    => 'appeal.theme-groups.index',
            'group_id'      => ModulGroup::byCode('appeals')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('appeal_theme'));

        ### Veteran
        ##################################################
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Доступ',
            'route_name'    => 'veteran.accesses.index',
            'group_id'      => ModulGroup::byCode('veteran')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('veteran_admin'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Отчеты',
            'route_name'    => 'veteran.dates.index',
            'group_id'      => ModulGroup::byCode('veteran')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('veteran_admin'));

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Отчет',
            'route_name'    => 'veteran.report',
            'group_id'      => ModulGroup::byCode('veteran')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('veteran_worker'));

        ### DECEAUSED
        ##################################################
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Распоряжения',
            'route_name'    => 'buh.deceased.reports.index',
            'group_id'      => ModulGroup::byCode('deceased')->id,
        ]);
        $modul->permissions()->attach(Permission::byCode('deceased_worker'));

        ### Telephone directory
        ##################################################
        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Доступ',
            'route_name'    => 'telephone.accesses.index',
            'group_id'      => ModulGroup::byCode('telephone')->id,
        ]);

        $modul = Modul::firstOrCreate([
            'in_production' => true,
            'name'          => 'Справочник',
            'route_name'    => 'telephone.glossary.index',
            'group_id'      => ModulGroup::byCode('telephone')->id,
        ]);
    }
}
