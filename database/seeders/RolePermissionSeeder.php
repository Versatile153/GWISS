<?php
namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // === Roles ===
        $roles = [
            ['name' => 'admin',   'label' => 'Administrator',        'description' => 'Full access to all school operations.'],
            ['name' => 'staff',   'label' => 'Staff / Teacher',      'description' => 'Teaching, grading, attendance.'],
            ['name' => 'parent',  'label' => 'Parent / Guardian',    'description' => 'View child records, fees, communicate.'],
            ['name' => 'student', 'label' => 'Student',              'description' => 'View results, timetable, resources.'],
        ];
        foreach ($roles as $r) Role::updateOrCreate(['name' => $r['name']], $r);

        // === Permissions ===
        $permissions = [
            // Students
            ['name' => 'students.view',    'label' => 'View students',           'group' => 'Students'],
            ['name' => 'students.create',  'label' => 'Create students',         'group' => 'Students'],
            ['name' => 'students.edit',    'label' => 'Edit students',           'group' => 'Students'],
            ['name' => 'students.delete',  'label' => 'Delete students',         'group' => 'Students'],
            // Staff
            ['name' => 'staff.view',       'label' => 'View staff',              'group' => 'Staff'],
            ['name' => 'staff.create',     'label' => 'Create staff',            'group' => 'Staff'],
            ['name' => 'staff.edit',       'label' => 'Edit staff',              'group' => 'Staff'],
            ['name' => 'staff.delete',     'label' => 'Delete staff',            'group' => 'Staff'],
            // Parents
            ['name' => 'parents.view',     'label' => 'View parents',            'group' => 'Parents'],
            ['name' => 'parents.create',   'label' => 'Create parents',          'group' => 'Parents'],
            ['name' => 'parents.edit',     'label' => 'Edit parents',            'group' => 'Parents'],
            // Academics
            ['name' => 'results.view',     'label' => 'View results',            'group' => 'Academics'],
            ['name' => 'results.enter',    'label' => 'Enter results',           'group' => 'Academics'],
            ['name' => 'results.approve',  'label' => 'Approve/publish results', 'group' => 'Academics'],
            ['name' => 'timetable.view',   'label' => 'View timetable',          'group' => 'Academics'],
            ['name' => 'attendance.mark',  'label' => 'Mark attendance',         'group' => 'Academics'],
            // Fees
            ['name' => 'fees.view',        'label' => 'View fees',               'group' => 'Finance'],
            ['name' => 'fees.manage',      'label' => 'Manage fees',             'group' => 'Finance'],
            ['name' => 'fees.pay',         'label' => 'Pay fees online',         'group' => 'Finance'],
            // Communication
            ['name' => 'messages.send',    'label' => 'Send messages',           'group' => 'Communication'],
            ['name' => 'announcements.create', 'label' => 'Create announcements', 'group' => 'Communication'],
            // Admin
            ['name' => 'settings.manage',  'label' => 'Manage settings',         'group' => 'Admin'],
            ['name' => 'users.manage',     'label' => 'Manage users',            'group' => 'Admin'],
            ['name' => 'reports.view',     'label' => 'View reports',            'group' => 'Admin'],
        ];
        foreach ($permissions as $p) Permission::updateOrCreate(['name' => $p['name']], $p);

        // === Assign permissions ===
        $admin = Role::where('name', 'admin')->first();
        $staff = Role::where('name', 'staff')->first();
        $parent = Role::where('name', 'parent')->first();
        $student = Role::where('name', 'student')->first();

        // Admin — everything
        $admin->permissions()->sync(Permission::all()->pluck('id'));

        // Staff — teaching & grading tools
        $staff->permissions()->sync(Permission::whereIn('name', [
            'students.view', 'results.view', 'results.enter', 'timetable.view',
            'attendance.mark', 'messages.send',
        ])->pluck('id'));

        // Parent — view child data, pay fees, message
        $parent->permissions()->sync(Permission::whereIn('name', [
            'results.view', 'timetable.view', 'fees.view', 'fees.pay', 'messages.send',
        ])->pluck('id'));

        // Student — view own data
        $student->permissions()->sync(Permission::whereIn('name', [
            'results.view', 'timetable.view', 'fees.view',
        ])->pluck('id'));

        // === Create default admin ===
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@gwiss.edu.ng'],
            [
                'name'     => 'GWISS Administrator',
                'password' => bcrypt('ChangeMe2026!'),
                'role_id'  => $admin->id,
                'status'   => 'active',
            ]
        );
    }
}