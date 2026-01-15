<?php
namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'label' => 'Users',
                'items' => [
                    [
                        'base'        => 'Users Management',
                        'permissions' => [
                            ['name' => 'View Users Management', 'permission' => 'view_users_management'],
                            ['name' => 'Create Users Management', 'permission' => 'create_users_management'],
                            ['name' => 'Edit Users Management', 'permission' => 'edit_users_management'],
                            ['name' => 'Delete Users Management', 'permission' => 'delete_users_management'],
                        ],
                    ],
                    [
                        'base'        => 'Doctor Profiles',
                        'permissions' => [
                            ['name' => 'View Doctor Profiles', 'permission' => 'view_doctor_profiles'],
                            ['name' => 'Create Doctor Profiles', 'permission' => 'create_doctor_profiles'],
                            ['name' => 'Edit Doctor Profiles', 'permission' => 'edit_doctor_profiles'],
                            ['name' => 'Delete Doctor Profiles', 'permission' => 'delete_doctor_profiles'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Appointments',
                'items' => [
                    [
                        'base'        => 'Appointments',
                        'permissions' => [
                            ['name' => 'View Appointments', 'permission' => 'view_appointments'],
                            ['name' => 'Create Appointments', 'permission' => 'create_appointments'],
                            ['name' => 'Edit Appointments', 'permission' => 'edit_appointments'],
                            ['name' => 'Delete Appointments', 'permission' => 'delete_appointments'],
                        ],
                    ],
                    [
                        'base'        => 'Template',
                        'permissions' => [
                            ['name' => 'View Appointment Templates', 'permission' => 'view_appointment_templates'],
                            ['name' => 'Create Appointment Templates', 'permission' => 'create_appointment_templates'],
                            ['name' => 'Edit Appointment Templates', 'permission' => 'edit_appointment_templates'],
                            ['name' => 'Delete Appointment Templates', 'permission' => 'delete_appointment_templates'],
                        ],
                    ],
                    [
                        'base'        => 'Pricing',
                        'permissions' => [
                            ['name' => 'View Appointment Pricing', 'permission' => 'view_appointment_pricing'],
                            ['name' => 'Create Appointment Pricing', 'permission' => 'create_appointment_pricing'],
                            ['name' => 'Edit Appointment Pricing', 'permission' => 'edit_appointment_pricing'],
                            ['name' => 'Delete Appointment Pricing', 'permission' => 'delete_appointment_pricing'],
                        ],
                    ],
                    [
                        'base'        => 'Schedule',
                        'permissions' => [
                            ['name' => 'View Appointment Schedule', 'permission' => 'view_appointment_schedule'],
                            ['name' => 'Create Appointment Schedule', 'permission' => 'create_appointment_schedule'],
                            ['name' => 'Edit Appointment Schedule', 'permission' => 'edit_appointment_schedule'],
                            ['name' => 'Delete Appointment Schedule', 'permission' => 'delete_appointment_schedule'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Patients',
                'items' => [
                    [
                        'base'        => 'Patient Records',
                        'permissions' => [
                            ['name' => 'View Patient Records', 'permission' => 'view_patient_records'],
                            ['name' => 'Create Patient Records', 'permission' => 'create_patient_records'],
                            ['name' => 'Edit Patient Records', 'permission' => 'edit_patient_records'],
                            ['name' => 'Delete Patient Records', 'permission' => 'delete_patient_records'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Schedules',
                'items' => [
                    [
                        'base'        => 'Schedule & Availability',
                        'permissions' => [
                            ['name' => 'View Schedule & Availability', 'permission' => 'view_schedule_availability'],
                            ['name' => 'Create Schedule & Availability', 'permission' => 'create_schedule_availability'],
                            ['name' => 'Edit Schedule & Availability', 'permission' => 'edit_schedule_availability'],
                            ['name' => 'Delete Schedule & Availability', 'permission' => 'delete_schedule_availability'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'Billing',
                'items' => [
                    [
                        'base'        => 'Billing & Invoices',
                        'permissions' => [
                            ['name' => 'View Billing & Invoices', 'permission' => 'view_billing_invoices'],
                            ['name' => 'Create Billing & Invoices', 'permission' => 'create_billing_invoices'],
                            ['name' => 'Edit Billing & Invoices', 'permission' => 'edit_billing_invoices'],
                            ['name' => 'Delete Billing & Invoices', 'permission' => 'delete_billing_invoices'],
                        ],
                    ],
                ],
            ],
            [
                'label' => 'System',
                'items' => [
                    [
                        'base'        => 'Notifications Settings',
                        'permissions' => [
                            ['name' => 'View Notifications Settings', 'permission' => 'view_notifications_settings'],
                            ['name' => 'Create Notifications Settings', 'permission' => 'create_notifications_settings'],
                            ['name' => 'Edit Notifications Settings', 'permission' => 'edit_notifications_settings'],
                            ['name' => 'Delete Notifications Settings', 'permission' => 'delete_notifications_settings'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($permissions as $group) {
            foreach ($group['items'] as $module) {
                foreach ($module['permissions'] as $perm) {
                    Permission::updateOrCreate(
                        ['permission' => $perm['permission']], // unique
                        [
                            'name'       => $perm['name'],
                            'base'       => $module['base'],
                            'label'      => $group['label']
                        ]
                    );
                }
            }
        }

        // make roles
        $roles = ['Admin', 'Manager', 'Staff'];
        foreach ($roles as $key => $role) {
            if ($key == 0) {
                $perms = Permission::pluck('id')->toArray();
            } else {
                $perms = Permission::inRandomOrder()->limit(10)->pluck('id')->toArray();
            }

            $dbRole              = new Role();
            $dbRole->name        = $role;
            $dbRole->permissions = $perms;
            $dbRole->save();
        }
    }
}
