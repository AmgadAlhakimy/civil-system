<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [


            /*
            |--------------------------------------------------------------------------
            | Dashboard
            |--------------------------------------------------------------------------
            */

            [
                'name' => 'access_dashboard',
                'name_ar' => '╪»╪«┘ê┘ ┘┘ê╪ص╪ر ╪د┘┘à╪╣┘┘ê┘à╪د╪ز',
                'module' => 'dashboard',
                'action' => 'access',
                'description' => '╪د┘╪│┘à╪د╪ص ╪ذ╪»╪«┘ê┘ ┘┘ê╪ص╪ر ╪د┘┘à╪╣┘┘ê┘à╪د╪ز',
            ],


            /*
            |--------------------------------------------------------------------------
            | Citizens
            |--------------------------------------------------------------------------
            */

            ['name' => 'citizens.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘'],
            ['name' => 'citizens.create', 'name_ar' => '╪ح╪╢╪د┘╪ر ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'create', 'description' => '╪ح╪╢╪د┘╪ر ┘à┘ê╪د╪╖┘ ╪ش╪»┘è╪»'],
            ['name' => 'citizens.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘'],
            ['name' => 'citizens.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘'],
            ['name' => 'citizens.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à┘ê╪د╪╖┘┘è┘ ╪د┘┘à╪ص╪░┘ê┘┘è┘'],
            ['name' => 'citizens.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘ ┘┘ç╪د╪خ┘è╪د┘ï'],
            ['name' => 'citizens.approve', 'name_ar' => '╪د╪╣╪ز┘à╪د╪» ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘ ╪ذ╪╣╪» ┘à╪▒╪د╪ش╪╣╪ز┘ç╪د'],
            ['name' => 'citizens.reject', 'name_ar' => '╪▒┘╪╢ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘ ┘à╪╣ ╪ز┘ê╪╢┘è╪ص ╪د┘╪│╪ذ╪ذ'],
            ['name' => 'citizens.resubmit', 'name_ar' => '╪ح╪╣╪د╪»╪ر ╪ز┘é╪»┘è┘à ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘', 'module' => 'citizens', 'action' => 'resubmit', 'description' => '╪ح╪╣╪د╪»╪ر ╪ز┘é╪»┘è┘à ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪د╪╖┘┘è┘ ┘┘┘à╪▒╪د╪ش╪╣╪ر'],

            /*
            |--------------------------------------------------------------------------
            | Passports
            |--------------------------------------------------------------------------
            */

            ['name' => 'passports.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ش┘ê╪د╪▓╪د╪ز'],
            ['name' => 'passports.create', 'name_ar' => '╪ح╪╢╪د┘╪ر ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'create', 'description' => '╪ح╪╢╪د┘╪ر ╪ش┘ê╪د╪▓ ╪ش╪»┘è╪»'],
            ['name' => 'passports.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ش┘ê╪د╪▓╪د╪ز'],
            ['name' => 'passports.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ش┘ê╪د╪▓╪د╪ز'],
            ['name' => 'passports.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ش┘ê╪د╪▓╪د╪ز ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'passports.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘╪ش┘ê╪د╪▓╪د╪ز ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ╪د┘┘╪╕╪د┘à'],
            ['name' => 'passports.approve', 'name_ar' => '╪د╪╣╪ز┘à╪د╪» ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪╖┘╪ذ╪د╪ز ╪د┘╪ش┘ê╪د╪▓╪د╪ز'],
            ['name' => 'passports.reject', 'name_ar' => '╪▒┘╪╢ ╪د┘╪ش┘ê╪د╪▓╪د╪ز', 'module' => 'passports', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪╖┘╪ذ╪د╪ز ╪د┘╪ش┘ê╪د╪▓╪د╪ز'],

            /*
            |--------------------------------------------------------------------------
            | Identity Cards
            |--------------------------------------------------------------------------
            */

            ['name' => 'identity_cards.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر'],
            ['name' => 'identity_cards.create', 'name_ar' => '╪ح╪╡╪»╪د╪▒ ╪ذ╪╖╪د┘é╪ر ╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'create', 'description' => '╪ح╪╡╪»╪د╪▒ ╪ذ╪╖╪د┘é╪ر ╪┤╪«╪╡┘è╪ر ╪ش╪»┘è╪»╪ر'],
            ['name' => 'identity_cards.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر'],
            ['name' => 'identity_cards.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر'],
            ['name' => 'identity_cards.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'identity_cards.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ╪د┘┘╪╕╪د┘à'],
            ['name' => 'identity_cards.approve', 'name_ar' => '╪د╪╣╪ز┘à╪د╪» ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪╖┘╪ذ╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر'],
            ['name' => 'identity_cards.reject', 'name_ar' => '╪▒┘╪╢ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪╖┘╪ذ╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر'],
            ['name' => 'identity_cards.resubmit', 'name_ar' => '╪ح╪╣╪د╪»╪ر ╪ز┘é╪»┘è┘à ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'resubmit', 'description' => '╪ح╪╣╪د╪»╪ر ╪ز┘é╪»┘è┘à ╪╖┘╪ذ╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر ╪د┘┘à╪▒┘┘ê╪╢╪ر'],
            ['name' => 'identity_cards.print', 'name_ar' => '╪╖╪ذ╪د╪╣╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر', 'module' => 'identity_cards', 'action' => 'print', 'description' => '╪╖╪ذ╪د╪╣╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪┤╪«╪╡┘è╪ر ╪ذ╪╡┘è╪║╪ر PDF'],

            /*
            |--------------------------------------------------------------------------
            | Family Cards
            |--------------------------------------------------------------------------
            */

            ['name' => 'family_cards.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر'],
            ['name' => 'family_cards.create', 'name_ar' => '╪ح╪╡╪»╪د╪▒ ╪ذ╪╖╪د┘é╪ر ╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ╪╖┘╪ذ ╪ح╪╡╪»╪د╪▒ ╪ذ╪╖╪د┘é╪ر ╪╣╪د╪خ┘┘è╪ر ╪ش╪»┘è╪»╪ر'],
            ['name' => 'family_cards.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر'],
            ['name' => 'family_cards.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر ┘ê┘┘é┘┘ç╪د ╪ح┘┘ë ╪│┘╪ر ╪د┘┘à╪ص╪░┘ê┘╪د╪ز'],
            ['name' => 'family_cards.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'family_cards.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ╪د┘┘╪╕╪د┘à'],
            ['name' => 'family_cards.approve', 'name_ar' => '╪د╪╣╪ز┘à╪د╪» ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪╖┘╪ذ╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر ┘ê╪ز╪ص╪»┘è╪» ╪ز┘ê╪د╪▒┘è╪« ╪د┘╪ح╪╡╪»╪د╪▒ ┘ê╪د┘╪د┘╪ز┘ç╪د╪ة'],
            ['name' => 'family_cards.reject', 'name_ar' => '╪▒┘╪╢ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪╖┘╪ذ╪د╪ز ╪ح╪╡╪»╪د╪▒ ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر'],
            ['name' => 'family_cards.print', 'name_ar' => '╪╖╪ذ╪د╪╣╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'print', 'description' => '╪╖╪ذ╪د╪╣╪ر ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر ╪ذ╪╡┘è╪║╪ر PDF ┘ê╪ز╪│╪ش┘è┘ ╪╣╪»╪» ┘à╪▒╪د╪ز ╪د┘╪╖╪ذ╪د╪╣╪ر'],
            ['name' => 'family_cards.resubmit', 'name_ar' => '╪ح╪╣╪د╪»╪ر ╪ز┘é╪»┘è┘à ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر', 'module' => 'family_cards', 'action' => 'resubmit', 'description' => '╪ح╪╣╪د╪»╪ر ╪ز┘é╪»┘è┘à ╪╖┘╪ذ╪د╪ز ╪د┘╪ذ╪╖╪د┘é╪د╪ز ╪د┘╪╣╪د╪خ┘┘è╪ر ╪د┘┘à╪▒┘┘ê╪╢╪ر'],

            /*
            |--------------------------------------------------------------------------
            | Birth Certificates
            |--------------------------------------------------------------------------
            */

            ['name' => 'birth_certificates.view', 'name_ar' => '╪╣╪▒╪╢ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪» ┘ê╪ز┘╪د╪╡┘è┘ ╪د┘╪┤┘ç╪د╪»╪د╪ز'],
            ['name' => 'birth_certificates.create', 'name_ar' => '╪ح┘╪┤╪د╪ة ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ╪╖┘╪ذ ╪ح╪╡╪»╪د╪▒ ╪┤┘ç╪د╪»╪ر ┘à┘è┘╪د╪» ╪ش╪»┘è╪»╪ر'],
            ['name' => 'birth_certificates.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»'],
            ['name' => 'birth_certificates.delete', 'name_ar' => '╪ص╪░┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪» ┘ê┘┘é┘┘ç╪د ╪ح┘┘ë ╪│┘╪ر ╪د┘┘à╪ص╪░┘ê┘╪د╪ز'],
            ['name' => 'birth_certificates.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪» ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'birth_certificates.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪» ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ╪د┘┘╪╕╪د┘à'],
            ['name' => 'birth_certificates.approve', 'name_ar' => '╪د╪╣╪ز┘à╪د╪» ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪╖┘╪ذ╪د╪ز ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪» ┘ê╪ز╪ص╪»┘è╪» ╪ز╪د╪▒┘è╪« ╪د┘╪ح╪╡╪»╪د╪▒'],
            ['name' => 'birth_certificates.print', 'name_ar' => '╪╖╪ذ╪د╪╣╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'print', 'description' => '╪╖╪ذ╪د╪╣╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪» ╪ذ╪╡┘è╪║╪ر PDF ┘ê╪ز╪│╪ش┘è┘ ╪╣╪»╪» ┘à╪▒╪د╪ز ╪د┘╪╖╪ذ╪د╪╣╪ر'],
            ['name' => 'birth_certificates.cancel', 'name_ar' => '╪ح┘╪║╪د╪ة ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'cancel', 'description' => '╪ح┘╪║╪د╪ة ╪╖┘╪ذ ╪┤┘ç╪د╪»╪ر ╪د┘┘à┘è┘╪د╪» ┘ê╪ز╪║┘è┘è╪▒ ╪ص╪د┘╪ز┘ç ╪ح┘┘ë ┘à┘╪║╪د╪ر'],
            ['name' => 'birth_certificates.reject', 'name_ar' => '╪▒┘╪╢ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»', 'module' => 'birth_certificates', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪╖┘╪ذ╪د╪ز ╪ح╪╡╪»╪د╪▒ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘à┘è┘╪د╪»'],

            /*
            |--------------------------------------------------------------------------
            | Death Certificates
            |--------------------------------------------------------------------------
            */

            ['name' => 'death_certificates.view', 'name_ar' => '╪╣╪▒╪╢ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر ┘ê╪ز┘╪د╪╡┘è┘ ╪د┘╪┤┘ç╪د╪»╪د╪ز'],
            ['name' => 'death_certificates.create', 'name_ar' => '╪ح┘╪┤╪د╪ة ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ╪╖┘╪ذ ╪ح╪╡╪»╪د╪▒ ╪┤┘ç╪د╪»╪ر ┘ê┘╪د╪ر ╪ش╪»┘è╪»╪ر'],
            ['name' => 'death_certificates.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر'],
            ['name' => 'death_certificates.delete', 'name_ar' => '╪ص╪░┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر ┘ê┘┘é┘┘ç╪د ╪ح┘┘ë ╪│┘╪ر ╪د┘┘à╪ص╪░┘ê┘╪د╪ز'],
            ['name' => 'death_certificates.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'death_certificates.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ╪د┘┘╪╕╪د┘à'],
            ['name' => 'death_certificates.approve', 'name_ar' => '╪د╪╣╪ز┘à╪د╪» ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪╖┘╪ذ╪د╪ز ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر ┘ê╪ز╪ص╪»┘è╪» ╪ز╪د╪▒┘è╪« ╪د┘╪ح╪╡╪»╪د╪▒'],
            ['name' => 'death_certificates.print', 'name_ar' => '╪╖╪ذ╪د╪╣╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'print', 'description' => '╪╖╪ذ╪د╪╣╪ر ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر ╪ذ╪╡┘è╪║╪ر PDF ┘ê╪ز╪│╪ش┘è┘ ╪╣╪»╪» ┘à╪▒╪د╪ز ╪د┘╪╖╪ذ╪د╪╣╪ر'],
            ['name' => 'death_certificates.cancel', 'name_ar' => '╪ح┘╪║╪د╪ة ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'cancel', 'description' => '╪ح┘╪║╪د╪ة ╪╖┘╪ذ ╪┤┘ç╪د╪»╪ر ╪د┘┘ê┘╪د╪ر ┘ê╪ز╪║┘è┘è╪▒ ╪ص╪د┘╪ز┘ç ╪ح┘┘ë ┘à┘╪║╪د╪ر'],
            ['name' => 'death_certificates.reject', 'name_ar' => '╪▒┘╪╢ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر', 'module' => 'death_certificates', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪╖┘╪ذ╪د╪ز ╪ح╪╡╪»╪د╪▒ ╪┤┘ç╪د╪»╪د╪ز ╪د┘┘ê┘╪د╪ر'],

            /*
            |--------------------------------------------------------------------------
            | Appointments
            |--------------------------------------------------------------------------
            */

            ['name' => 'appointments.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘┘à┘ê╪د╪╣┘è╪» ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'appointments.create', 'name_ar' => '╪ص╪ش╪▓ ┘à┘ê╪╣╪»', 'module' => 'appointments', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ┘à┘ê╪╣╪» ╪ش╪»┘è╪» ┘ê╪ص╪ش╪▓ ┘à┘ê╪╣╪» ┘┘┘à┘ê╪د╪╖┘'],
            ['name' => 'appointments.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à┘ê╪╣╪»'],
            ['name' => 'appointments.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘┘à┘ê╪د╪╣┘è╪»'],
            ['name' => 'appointments.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à┘ê╪د╪╣┘è╪» ╪د┘┘à╪ص╪░┘ê┘╪ر soft delete'],
            ['name' => 'appointments.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘┘à┘ê╪د╪╣┘è╪» ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],
            ['name' => 'appointments.confirm', 'name_ar' => '╪ز╪ث┘â┘è╪» ╪د┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'confirm', 'description' => '╪ز╪ث┘â┘è╪» ╪د┘┘à┘ê╪╣╪» ┘ê╪ز╪│╪ش┘è┘ ╪د┘┘à╪│╪ز╪«╪»┘à ╪د┘╪░┘è ╪ث┘â╪»┘ç ┘ê┘ê┘é╪ز ╪د┘╪ز╪ث┘â┘è╪»'],
            ['name' => 'appointments.attend', 'name_ar' => '╪ز╪│╪ش┘è┘ ╪د┘╪ص╪╢┘ê╪▒', 'module' => 'appointments', 'action' => 'attend', 'description' => '╪ز╪│╪ش┘è┘ ╪ص╪╢┘ê╪▒ ╪د┘┘à┘ê╪د╪╖┘ ┘┘┘à┘ê╪╣╪»'],
            ['name' => 'appointments.no_show', 'name_ar' => '╪ز╪│╪ش┘è┘ ╪╣╪»┘à ╪د┘╪ص╪╢┘ê╪▒', 'module' => 'appointments', 'action' => 'no_show', 'description' => '╪ز╪│╪ش┘è┘ ╪╣╪»┘à ╪ص╪╢┘ê╪▒ ╪د┘┘à┘ê╪د╪╖┘ ┘┘┘à┘ê╪╣╪»'],
            ['name' => 'appointments.cancel', 'name_ar' => '╪ح┘╪║╪د╪ة ╪د┘┘à┘ê╪د╪╣┘è╪»', 'module' => 'appointments', 'action' => 'cancel', 'description' => '╪ح┘╪║╪د╪ة ╪د┘┘à┘ê╪╣╪» ╪ح╪░╪د ┘â╪د┘╪ز ╪ص╪د┘╪ز┘ç ┘é┘è╪» ╪د┘╪د┘╪ز╪╕╪د╪▒ ╪ث┘ê ┘à╪ج┘â╪»┘ï╪د'],

            /*
            |--------------------------------------------------------------------------
            | Branches
            |--------------------------------------------------------------------------
            */

            ['name' => 'branches.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘╪▒┘ê╪╣', 'module' => 'branches', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘┘╪▒┘ê╪╣ ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'branches.create', 'name_ar' => '╪ح╪╢╪د┘╪ر ┘╪▒╪╣', 'module' => 'branches', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ┘╪▒╪╣ ╪ش╪»┘è╪» ┘┘è ╪د┘┘╪╕╪د┘à'],
            ['name' => 'branches.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘┘╪▒┘ê╪╣', 'module' => 'branches', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘╪▒┘ê╪╣ ╪د┘┘à┘ê╪ش┘ê╪»╪ر'],
            ['name' => 'branches.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘╪▒┘ê╪╣', 'module' => 'branches', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘┘╪▒┘ê╪╣ ╪║┘è╪▒ ╪د┘┘à╪▒╪ز╪ذ╪╖╪ر ╪ذ┘à╪│╪ز╪«╪»┘à┘è┘'],
            ['name' => 'branches.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘╪▒┘ê╪╣', 'module' => 'branches', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘╪▒┘ê╪╣ ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'branches.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘┘╪▒┘ê╪╣', 'module' => 'branches', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘┘╪▒┘ê╪╣ ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],

            /*
            |--------------------------------------------------------------------------
            | Districts
            |--------------------------------------------------------------------------
            */

            ['name' => 'districts.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘à╪»┘è╪▒┘è╪د╪ز', 'module' => 'districts', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘┘à╪»┘è╪▒┘è╪د╪ز ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'districts.create', 'name_ar' => '╪ح╪╢╪د┘╪ر ┘à╪»┘è╪▒┘è╪ر', 'module' => 'districts', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ┘à╪»┘è╪▒┘è╪ر ╪ش╪»┘è╪»╪ر ┘ê╪▒╪ذ╪╖┘ç╪د ╪ذ┘à╪ص╪د┘╪╕╪ر'],
            ['name' => 'districts.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘┘à╪»┘è╪▒┘è╪د╪ز', 'module' => 'districts', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à╪»┘è╪▒┘è╪د╪ز ╪د┘┘à┘ê╪ش┘ê╪»╪ر'],
            ['name' => 'districts.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘à╪»┘è╪▒┘è╪د╪ز', 'module' => 'districts', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘┘à╪»┘è╪▒┘è╪د╪ز'],
            ['name' => 'districts.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à╪»┘è╪▒┘è╪د╪ز', 'module' => 'districts', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à╪»┘è╪▒┘è╪د╪ز ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'districts.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘┘à╪»┘è╪▒┘è╪د╪ز', 'module' => 'districts', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘┘à╪»┘è╪▒┘è╪د╪ز ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],

            /*
            |--------------------------------------------------------------------------
            | Governorates
            |--------------------------------------------------------------------------
            */

            ['name' => 'governorates.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘à╪ص╪د┘╪╕╪د╪ز', 'module' => 'governorates', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘┘à╪ص╪د┘╪╕╪د╪ز ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'governorates.create', 'name_ar' => '╪ح┘╪┤╪د╪ة ┘à╪ص╪د┘╪╕╪ر', 'module' => 'governorates', 'action' => 'create', 'description' => '╪ح╪╢╪د┘╪ر ┘à╪ص╪د┘╪╕╪ر ╪ش╪»┘è╪»╪ر ╪ح┘┘ë ╪د┘┘╪╕╪د┘à'],
            ['name' => 'governorates.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘┘à╪ص╪د┘╪╕╪د╪ز', 'module' => 'governorates', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à╪ص╪د┘╪╕╪د╪ز ╪د┘┘à╪│╪ش┘╪ر'],
            ['name' => 'governorates.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘à╪ص╪د┘╪╕╪د╪ز', 'module' => 'governorates', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘┘à╪ص╪د┘╪╕╪د╪ز ╪ص╪░┘┘ï╪د ╪╣╪د╪»┘è┘ï╪د'],
            ['name' => 'governorates.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à╪ص╪د┘╪╕╪د╪ز', 'module' => 'governorates', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à╪ص╪د┘╪╕╪د╪ز ╪د┘┘à╪ص╪░┘ê┘╪ر ╪ص╪░┘┘ï╪د ┘╪د╪╣┘à┘ï╪د'],
            ['name' => 'governorates.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘┘à╪ص╪د┘╪╕╪د╪ز', 'module' => 'governorates', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘┘à╪ص╪د┘╪╕╪د╪ز ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],

            /*
            |--------------------------------------------------------------------------
            | Service Requests
            |--------------------------------------------------------------------------
            */

            ['name' => 'service_requests.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘╪╖┘╪ذ╪د╪ز ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'service_requests.create', 'name_ar' => '╪ح┘╪┤╪د╪ة ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ╪╖┘╪ذ ╪«╪»┘à╪ر ╪ش╪»┘è╪»'],
            ['name' => 'service_requests.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪╖┘╪ذ╪د╪ز ╪د┘╪«╪»┘à╪د╪ز'],
            ['name' => 'service_requests.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪╖┘╪ذ╪د╪ز ╪د┘╪«╪»┘à╪د╪ز ╪ص╪░┘┘ï╪د ╪╣╪د╪»┘è┘ï╪د'],
            ['name' => 'service_requests.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪╖┘╪ذ╪د╪ز ╪د┘╪«╪»┘à╪د╪ز ╪د┘┘à╪ص╪░┘ê┘╪ر ╪ص╪░┘┘ï╪د ┘╪د╪╣┘à┘ï╪د'],
            ['name' => 'service_requests.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪╖┘╪ذ╪د╪ز ╪د┘╪«╪»┘à╪د╪ز ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],
            ['name' => 'service_requests.approve', 'name_ar' => '╪د┘┘à┘ê╪د┘┘é╪ر ╪╣┘┘ë ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'approve', 'description' => '╪د╪╣╪ز┘à╪د╪» ╪╖┘╪ذ╪د╪ز ╪د┘╪«╪»┘à╪د╪ز ┘ê╪ح┘╪┤╪د╪ة ╪ذ╪╖╪د┘é╪ر ╪د┘┘ç┘ê┘è╪ر ╪╣┘╪» ╪د┘╪╖╪ذ╪د┘é ┘┘ê╪╣ ╪د┘╪«╪»┘à╪ر'],
            ['name' => 'service_requests.reject', 'name_ar' => '╪▒┘╪╢ ╪د┘╪╖┘╪ذ╪د╪ز', 'module' => 'service_requests', 'action' => 'reject', 'description' => '╪▒┘╪╢ ╪╖┘╪ذ╪د╪ز ╪د┘╪«╪»┘à╪د╪ز ┘à╪╣ ╪ز╪│╪ش┘è┘ ╪│╪ذ╪ذ ╪د┘╪▒┘╪╢'],

            /*
            |--------------------------------------------------------------------------
            | Service Fees
            |--------------------------------------------------------------------------
            */

            ['name' => 'service_fees.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪▒╪│┘ê┘à', 'module' => 'service_fees', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪▒╪│┘ê┘à ╪د┘╪«╪»┘à╪د╪ز ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'service_fees.create', 'name_ar' => '╪ح┘╪┤╪د╪ة ╪د┘╪▒╪│┘ê┘à', 'module' => 'service_fees', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ╪▒╪│┘ê┘à ╪ش╪»┘è╪»╪ر ┘┘╪«╪»┘à╪د╪ز'],
            ['name' => 'service_fees.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪▒╪│┘ê┘à', 'module' => 'service_fees', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪▒╪│┘ê┘à ╪د┘╪«╪»┘à╪د╪ز'],
            ['name' => 'service_fees.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪▒╪│┘ê┘à', 'module' => 'service_fees', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪▒╪│┘ê┘à ╪د┘╪«╪»┘à╪د╪ز ╪ص╪░┘┘ï╪د ╪╣╪د╪»┘è┘ï╪د'],
            ['name' => 'service_fees.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪▒╪│┘ê┘à', 'module' => 'service_fees', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪▒╪│┘ê┘à ╪د┘╪«╪»┘à╪د╪ز ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'service_fees.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘╪▒╪│┘ê┘à', 'module' => 'service_fees', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪▒╪│┘ê┘à ╪د┘╪«╪»┘à╪د╪ز ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],

            /*
            |--------------------------------------------------------------------------
            | Reports
            |--------------------------------------------------------------------------
            */

            ['name' => 'reports.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘╪ز┘é╪د╪▒┘è╪▒ ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'reports.create', 'name_ar' => '╪ح┘╪┤╪د╪ة ╪د┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'create', 'description' => '╪ح┘╪┤╪د╪ة ╪د┘╪ز┘é╪د╪▒┘è╪▒ ┘ê╪ز┘ê┘┘è╪» ┘à┘┘╪د╪ز┘ç╪د'],
            ['name' => 'reports.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘╪ز┘é╪د╪▒┘è╪▒'],
            ['name' => 'reports.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘╪ز┘é╪د╪▒┘è╪▒ ╪ص╪░┘┘ï╪د ╪╣╪د╪»┘è┘ï╪د'],
            ['name' => 'reports.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘╪ز┘é╪د╪▒┘è╪▒ ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'reports.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪د┘╪ز┘é╪د╪▒┘è╪▒ ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز'],
            ['name' => 'reports.download', 'name_ar' => '╪ز╪ص┘à┘è┘ ╪د┘╪ز┘é╪د╪▒┘è╪▒', 'module' => 'reports', 'action' => 'download', 'description' => '╪ز╪ص┘à┘è┘ ┘à┘┘╪د╪ز ╪د┘╪ز┘é╪د╪▒┘è╪▒ ╪د┘┘à┘â╪ز┘à┘╪ر'],

            /*
            |--------------------------------------------------------------------------
            | Backups
            |--------------------------------------------------------------------------
            */

            ['name' => 'backups.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر', 'module' => 'backups', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر ┘ê╪ز┘╪د╪╡┘è┘┘ç╪د'],
            ['name' => 'backups.create_database', 'name_ar' => '╪ح┘╪┤╪د╪ة ┘╪│╪«╪ر ┘┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز', 'module' => 'backups', 'action' => 'create_database', 'description' => '╪ح┘╪┤╪د╪ة ┘╪│╪«╪ر ╪د╪ص╪ز┘è╪د╪╖┘è╪ر ┘┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز ┘┘é╪╖'],
            ['name' => 'backups.create_full', 'name_ar' => '╪ح┘╪┤╪د╪ة ┘╪│╪«╪ر ┘â╪د┘à┘╪ر ┘┘┘╪╕╪د┘à', 'module' => 'backups', 'action' => 'create_full', 'description' => '╪ح┘╪┤╪د╪ة ┘╪│╪«╪ر ╪د╪ص╪ز┘è╪د╪╖┘è╪ر ╪ز╪┤┘à┘ ┘é╪د╪╣╪»╪ر ╪د┘╪ذ┘è╪د┘╪د╪ز ┘ê┘à┘┘╪د╪ز ╪د┘┘╪╕╪د┘à ╪د┘┘à┘ç┘à╪ر'],
            ['name' => 'backups.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر', 'module' => 'backups', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر ┘ê┘à┘┘╪د╪ز┘ç╪د ┘ê╪│╪ش┘╪د╪ز┘ç╪د'],
            ['name' => 'backups.download', 'name_ar' => '╪ز┘╪▓┘è┘ ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر', 'module' => 'backups', 'action' => 'download', 'description' => '╪ز┘╪▓┘è┘ ┘à┘┘╪د╪ز ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر ╪د┘┘à┘â╪ز┘à┘╪ر'],
            ['name' => 'backups.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è╪ر', 'module' => 'backups', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘╪╕╪د┘à ┘à┘ ┘╪│╪«╪ر ╪د╪ص╪ز┘è╪د╪╖┘è╪ر'],
            /*
            |--------------------------------------------------------------------------
            | Audit Logs
            |--------------------------------------------------------------------------
            */

            ['name' => 'audit_logs.view', 'name_ar' => '╪╣╪▒╪╢ ╪│╪ش┘ ╪د┘╪ز╪»┘é┘è┘é', 'module' => 'audit_logs', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ┘é╪د╪خ┘à╪ر ╪│╪ش┘╪د╪ز ╪د┘╪ز╪»┘é┘è┘é ┘ê╪ز┘╪د╪╡┘è┘ ╪د┘╪╣┘à┘┘è╪د╪ز ╪د┘╪ز┘è ╪ز┘à╪ز ╪»╪د╪«┘ ╪د┘┘╪╕╪د┘à'],

            /*
            |--------------------------------------------------------------------------
            | Users
            |--------------------------------------------------------------------------
            */

            ['name' => 'users.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘', 'module' => 'users', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘'],
            ['name' => 'users.create', 'name_ar' => '╪ح╪╢╪د┘╪ر ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘', 'module' => 'users', 'action' => 'create', 'description' => '╪ح╪╢╪د┘╪ر ┘à╪│╪ز╪«╪»┘à ╪ش╪»┘è╪»'],
            ['name' => 'users.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘', 'module' => 'users', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪ذ┘è╪د┘╪د╪ز ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘'],
            ['name' => 'users.delete', 'name_ar' => '╪ص╪░┘ ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘', 'module' => 'users', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘'],
            ['name' => 'users.restore', 'name_ar' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘', 'module' => 'users', 'action' => 'restore', 'description' => '╪د╪│╪ز╪╣╪د╪»╪ر ╪ص╪│╪د╪ذ╪د╪ز ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘ ╪د┘┘à╪ص╪░┘ê┘╪ر'],
            ['name' => 'users.force_delete', 'name_ar' => '╪د┘╪ص╪░┘ ╪د┘┘┘ç╪د╪خ┘è ┘┘┘à╪│╪ز╪«╪»┘à┘è┘', 'module' => 'users', 'action' => 'force_delete', 'description' => '╪ص╪░┘ ╪ص╪│╪د╪ذ╪د╪ز ╪د┘┘à╪│╪ز╪«╪»┘à┘è┘ ┘┘ç╪د╪خ┘è┘ï╪د ┘à┘ ╪د┘┘╪╕╪د┘à'],
            /*
            |--------------------------------------------------------------------------
            | Roles
            |--------------------------------------------------------------------------
            */

            ['name' => 'roles.view', 'name_ar' => '╪╣╪▒╪╢ ╪د┘╪ث╪»┘ê╪د╪▒', 'module' => 'roles', 'action' => 'view', 'description' => '╪╣╪▒╪╢ ╪د┘╪ث╪»┘ê╪د╪▒ ┘ê╪د┘╪╡┘╪د╪ص┘è╪د╪ز'],
            ['name' => 'roles.create', 'name_ar' => '╪ح╪╢╪د┘╪ر ╪د┘╪ث╪»┘ê╪د╪▒', 'module' => 'roles', 'action' => 'create', 'description' => '╪ح╪╢╪د┘╪ر ╪»┘ê╪▒ ╪ش╪»┘è╪»'],
            ['name' => 'roles.update', 'name_ar' => '╪ز╪╣╪»┘è┘ ╪د┘╪ث╪»┘ê╪د╪▒', 'module' => 'roles', 'action' => 'update', 'description' => '╪ز╪╣╪»┘è┘ ╪د┘╪ث╪»┘ê╪د╪▒ ┘ê╪د┘╪╡┘╪د╪ص┘è╪د╪ز'],
            ['name' => 'roles.delete', 'name_ar' => '╪ص╪░┘ ╪د┘╪ث╪»┘ê╪د╪▒', 'module' => 'roles', 'action' => 'delete', 'description' => '╪ص╪░┘ ╪د┘╪ث╪»┘ê╪د╪▒'],

            /*
            |--------------------------------------------------------------------------
            | Settings
            |--------------------------------------------------------------------------
            */

            ['name' => 'settings.backup', 'name_ar' => '╪ح╪»╪د╪▒╪ر ╪ح╪╣╪»╪د╪»╪د╪ز ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è', 'module' => 'settings', 'action' => 'backup', 'description' => '╪ح╪»╪د╪▒╪ر ╪ح╪╣╪»╪د╪»╪د╪ز ╪د┘┘╪│╪« ╪د┘╪د╪ص╪ز┘è╪د╪╖┘è ╪د┘╪ز┘┘é╪د╪خ┘è'],
        ];

        /*
        |--------------------------------------------------------------------------
        | Create Permissions
        |--------------------------------------------------------------------------
        */

        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                [
                    'name' => $permissionData['name'],
                    'guard_name' => 'web',
                ],
                [
                    'id' => (string)Str::uuid(),
                    'name_ar' => $permissionData['name_ar'],
                    'module' => $permissionData['module'],
                    'action' => $permissionData['action'],
                    'description' => $permissionData['description'],
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $roles = [
            ['name' => '┘à╪»┘è╪▒ ╪د┘┘╪╕╪د┘à'],
            ['name' => '┘à┘ê╪╕┘ ╪د┘╪ز╪│╪ش┘è┘'],
            ['name' => '┘à┘ê╪╕┘ ╪د┘╪ش┘ê╪د╪▓╪د╪ز'],
            ['name' => '╪د┘┘à╪╣╪ز┘à╪»'],
            ['name' => '╪ش┘ç╪ر ╪«╪د╪╡╪ر'],
        ];

        /*
        |--------------------------------------------------------------------------
        | Create Roles
        |--------------------------------------------------------------------------
        */

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                [
                    'name' => $roleData['name'],
                    'guard_name' => 'web',
                ],
                [
                    'id' => (string)Str::uuid(),
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Get Roles
        |--------------------------------------------------------------------------
        */

        $admin = Role::where('name', '┘à╪»┘è╪▒ ╪د┘┘╪╕╪د┘à')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $registrationOfficer = Role::where('name', '┘à┘ê╪╕┘ ╪د┘╪ز╪│╪ش┘è┘')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $passportOfficer = Role::where('name', '┘à┘ê╪╕┘ ╪د┘╪ش┘ê╪د╪▓╪د╪ز')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $approver = Role::where('name', '╪د┘┘à╪╣╪ز┘à╪»')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $privateEntity = Role::where('name', '╪ش┘ç╪ر ╪«╪د╪╡╪ر')
            ->where('guard_name', 'web')
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Assign Permissions
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        $admin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        /*
        |--------------------------------------------------------------------------
        | Registration Officer
        |--------------------------------------------------------------------------
        */

        $registrationOfficer->syncPermissions([
            'citizens.view',
            'citizens.create',
            'citizens.update',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Passport Officer
        |--------------------------------------------------------------------------
        */

        $passportOfficer->syncPermissions([
            'citizens.view',
            'passports.view',
            'passports.create',
            'passports.update',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Approver
        |--------------------------------------------------------------------------
        */

        $approver->syncPermissions([
            'citizens.view',
            'passports.view',
            'passports.approve',
            'passports.reject',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Private Entity
        |--------------------------------------------------------------------------
        */

        $privateEntity->syncPermissions([
            'citizens.view',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Clear Permission Cache
        |--------------------------------------------------------------------------
        */

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
