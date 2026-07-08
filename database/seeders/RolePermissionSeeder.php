<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'caja.abrir', 'caja.cerrar', 'caja.ver',
            'pedido.crear', 'pedido.ver', 'pedido.editar', 'pedido.cancelar', 'pedido.cambiar-estado',
            'producto.ver', 'producto.gestionar',
            'categoria.ver', 'categoria.gestionar',
            'menu.ver', 'menu.gestionar',
            'mesa.ver', 'mesa.gestionar',
            'cliente.ver', 'cliente.gestionar',
            'movimiento.ver', 'movimiento.crear',
            'reporte.ver',
            'negocio.gestionar',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $cajero = Role::firstOrCreate(['name' => 'cajero']);
        $cajero->givePermissionTo([
            'caja.abrir', 'caja.cerrar', 'caja.ver',
            'pedido.crear', 'pedido.ver',
            'movimiento.ver', 'movimiento.crear',
            'cliente.ver',
            'reporte.ver',
            'negocio.gestionar',
        ]);

        $mesero = Role::firstOrCreate(['name' => 'mesero']);
        $mesero->givePermissionTo([
            'mesa.ver', 'mesa.gestionar',
            'pedido.crear', 'pedido.ver', 'pedido.editar',
            'cliente.ver', 'cliente.gestionar',
        ]);

        $cocinero = Role::firstOrCreate(['name' => 'cocinero']);
        $cocinero->givePermissionTo([
            'pedido.ver',
            'pedido.cambiar-estado',
        ]);

        $master = Role::firstOrCreate(['name' => 'master']);
        $master->givePermissionTo(Permission::all());

        $masterUser = \App\Models\User::firstOrCreate(
            ['email' => 'master@restaurant.com'],
            [
                'name' => 'Master',
                'password' => bcrypt('admin123'),
                'is_master' => true,
            ]
        );
        if (!$masterUser->hasRole('master')) {
            $masterUser->assignRole('master');
        }
    }
}
