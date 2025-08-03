<?php
namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'create',
            'edit',
            'delete',
            'view'
        ];

        foreach ($permissions as $item) {
            $permission = new Permission();
            $permission->name = $item;
            $permission->guard_name = 'api';
            $permission->save();
        }

        $rootRole = Role::create(['name' => 'root', 'guard_name' => 'api']);
        $administradorRole = Role::create(['name' => 'administrador', 'guard_name' => 'api']);
        $estudianteRole = Role::create(['name' => 'estudiante', 'guard_name' => 'api']);

        $rootRole->givePermissionTo(Permission::all());
        $administradorRole->givePermissionTo(Permission::all());
        $estudianteRole->givePermissionTo(Permission::all());

        $users = [
            [
                'email' => 'administrador@academia.com',
                'password' => Hash::make('password123'),
                'roles' => ['administrador'],
                'is_enabled' => true,
            ],
            [
                'email' => 'estudiante@academia.com',
                'password' => Hash::make('password123'),
                'roles' => ['estudiante'],
                'is_enabled' => true,
            ],
            [
                'email' => 'root@academia.com',
                'password' => Hash::make('password123'),
                'roles' => ['root'],
                'is_enabled' => true,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'email' => $userData['email'],
                'password' => $userData['password'],
                'is_enabled' => $userData['is_enabled'],
            ])->assignRole($userData['roles']);
            $userDetail = new UserDetail();
            switch ($userData['roles'][0]) {
                case 'administrador':
                    $userDetail->first_name = 'Usuario';
                    $userDetail->last_name = 'Admin';
                    break;
                case 'estudiante':
                    $userDetail->first_name = 'Usuario';
                    $userDetail->last_name = 'Estudiante';
                    break;
                case 'root':
                    $userDetail->first_name = 'Usuario';
                    $userDetail->last_name = 'Root';
                    break;
            }
            $userDetail->user_id = $user['id'];
            $userDetail->save();

        }
    }
}

