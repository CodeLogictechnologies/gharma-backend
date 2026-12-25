<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

class AdminSeeder extends Seeder
{
    /**
     * Seeds roles, all permissions and admin users with full access.
     *
     * Default credentials:
     *   Super Admin : admin@example.com / Admin@123
     *   Admin       : admin@gharma.com  / Admin@123
     */
    public function run(): void
    {
        // Roles, permissions and default organization
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            OrganizationSeeder::class,
        ]);

        $orgId = DB::table('organizations')->where('name', 'Gharma')->value('id')
            ?? '7c9e6679-7425-40de-944b-e07fc1f90ae7';

        $users = [
            [
                'id'             => '550e8400-e29b-41d4-a716-446655440000',
                'name'           => 'Administrator',
                'email'          => 'admin@example.com',
                'phone'          => '9800000000',
                'password'       => 'Admin@123',
                'role'           => 'Super Admin',
                'profile_id'     => '550e8400-e29b-41d4-a716-446655440100',
                'first_name'     => 'Super',
                'last_name'      => 'Admin',
                'userorg_id'     => '550e8400-e29b-41d4-a716-446655440200',
            ],
            [
                'id'             => '550e8400-e29b-41d4-a716-446655440010',
                'name'           => 'Admin',
                'email'          => 'admin@gharma.com',
                'phone'          => '9800000001',
                'password'       => 'Admin@123',
                'role'           => 'Admin',
                'profile_id'     => '550e8400-e29b-41d4-a716-446655440101',
                'first_name'     => 'Gharma',
                'last_name'      => 'Admin',
                'userorg_id'     => '550e8400-e29b-41d4-a716-446655440201',
            ],
        ];

        $now = now();

        foreach ($users as $data) {
            // 1. User
            DB::table('users')->updateOrInsert(
                ['email' => $data['email']],
                [
                    'id'           => $data['id'],
                    'name'         => $data['name'],
                    'phone'        => $data['phone'],
                    'password'     => Hash::make($data['password']),
                    'user_status'  => 'Approve',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]
            );

            // 2. Profile
            $profileData = [
                'orgid'      => $orgId,
                'full_name'  => $data['name'],
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'username'   => $data['email'],
                'gender'     => 'Male',
                'phone'      => $data['phone'],
                'address'    => 'Kathmandu, Nepal',
                'type'       => 'user',
                'status'     => 'Y',
                'updated_at' => $now,
            ];

            $existingProfile = DB::table('profiles')->where('user_id', $data['id'])->first();
            if ($existingProfile) {
                DB::table('profiles')->where('id', $existingProfile->id)->update($profileData);
            } else {
                DB::table('profiles')->insert($profileData + [
                    'id'         => $data['profile_id'],
                    'user_id'    => $data['id'],
                    'created_at' => $now,
                ]);
            }

            // 3. User -> Organization mapping
            $existingUserOrg = DB::table('userorganizations')
                ->where('userid', $data['id'])
                ->where('orgid', $orgId)
                ->first();

            if ($existingUserOrg) {
                DB::table('userorganizations')->where('id', $existingUserOrg->id)->update([
                    'status'     => 'Y',
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('userorganizations')->insert([
                    'id'         => $data['userorg_id'],
                    'userid'     => $data['id'],
                    'orgid'      => $orgId,
                    'status'     => 'Y',
                    'postedby'   => 'seeder',
                    'modified'   => 'seeder',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // 4. Assign role
            $roleId = DB::table('roles')->where('name', $data['role'])->value('id');

            if ($roleId) {
                DB::table('model_has_roles')
                    ->where('model_id', $data['id'])
                    ->where('model_type', User::class)
                    ->delete();

                DB::table('model_has_roles')->insert([
                    'role_id'    => $roleId,
                    'model_type' => User::class,
                    'model_id'   => $data['id'],
                ]);
            }
        }

        // 5. Give Super Admin and Admin roles every permission
        $permissionIds = DB::table('permissions')->pluck('id');
        $roleIds = DB::table('roles')
            ->whereIn('name', ['Super Admin', 'Admin'])
            ->pluck('id');

        foreach ($roleIds as $roleId) {
            foreach ($permissionIds as $permissionId) {
                DB::table('role_has_permissions')->insertOrIgnore([
                    'permission_id' => $permissionId,
                    'role_id'       => $roleId,
                ]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info('Admin seeder completed: roles, permissions and admin users are ready.');
    }
}
