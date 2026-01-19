<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Farmer Management
            ['name' => 'farmers.view', 'display_name' => 'View Farmers', 'module' => 'farmers'],
            ['name' => 'farmers.create', 'display_name' => 'Create Farmers', 'module' => 'farmers'],
            ['name' => 'farmers.edit', 'display_name' => 'Edit Farmers', 'module' => 'farmers'],
            ['name' => 'farmers.delete', 'display_name' => 'Delete Farmers', 'module' => 'farmers'],
            
            // Loan Management
            ['name' => 'loans.view', 'display_name' => 'View Loans', 'module' => 'loans'],
            ['name' => 'loans.create', 'display_name' => 'Create Loans', 'module' => 'loans'],
            ['name' => 'loans.approve', 'display_name' => 'Approve Loans', 'module' => 'loans'],
            ['name' => 'loans.repayments', 'display_name' => 'Record Repayments', 'module' => 'loans'],
            
            // Produce Management
            ['name' => 'produce.view', 'display_name' => 'View Produce', 'module' => 'produce'],
            ['name' => 'produce.purchase', 'display_name' => 'Record Purchase', 'module' => 'produce'],
            ['name' => 'produce.sell', 'display_name' => 'Record Sale', 'module' => 'produce'],
            ['name' => 'produce.prices', 'display_name' => 'Manage Prices', 'module' => 'produce'],
            
            // Employee Management
            ['name' => 'employees.view', 'display_name' => 'View Employees', 'module' => 'employees'],
            ['name' => 'employees.create', 'display_name' => 'Create Employees', 'module' => 'employees'],
            ['name' => 'employees.edit', 'display_name' => 'Edit Employees', 'module' => 'employees'],
            ['name' => 'employees.salary', 'display_name' => 'Process Salary', 'module' => 'employees'],
            
            // Reports
            ['name' => 'reports.financial', 'display_name' => 'Financial Reports', 'module' => 'reports'],
            ['name' => 'reports.operational', 'display_name' => 'Operational Reports', 'module' => 'reports'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'module' => 'reports'],
            
            // User Management
            ['name' => 'users.view', 'display_name' => 'View Users', 'module' => 'users'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'module' => 'users'],
            ['name' => 'users.edit', 'display_name' => 'Edit Users', 'module' => 'users'],
            ['name' => 'users.delete', 'display_name' => 'Delete Users', 'module' => 'users'],
            
            // Branch Management
            ['name' => 'branches.view', 'display_name' => 'View Branches', 'module' => 'branches'],
            ['name' => 'branches.create', 'display_name' => 'Create Branches', 'module' => 'branches'],
            ['name' => 'branches.edit', 'display_name' => 'Edit Branches', 'module' => 'branches'],
            
            // Settings
            ['name' => 'settings.view', 'display_name' => 'View Settings', 'module' => 'settings'],
            ['name' => 'settings.edit', 'display_name' => 'Edit Settings', 'module' => 'settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission['name']], $permission);
        }

        // Create roles
        $roles = [
            [
                'name' => 'administrator',
                'display_name' => 'Administrator',
                'description' => 'Full system access'
            ],
            [
                'name' => 'branch_manager',
                'display_name' => 'Branch Manager',
                'description' => 'Branch-level management access'
            ],
            [
                'name' => 'data_entry_officer',
                'display_name' => 'Data Entry Officer',
                'description' => 'CRUD operations for transactions'
            ],
            [
                'name' => 'accountant',
                'display_name' => 'Accountant',
                'description' => 'Financial modules and reports access'
            ],
            [
                'name' => 'auditor',
                'display_name' => 'Auditor/Viewer',
                'description' => 'Read-only access to all modules'
            ]
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(['name' => $roleData['name']], $roleData);
            
            // Assign permissions based on role
            $this->assignPermissionsToRole($role);
        }
    }

    private function assignPermissionsToRole(Role $role): void
    {
        $allPermissions = Permission::all();
        
        switch ($role->name) {
            case 'administrator':
                // Administrator gets all permissions
                $role->permissions()->sync($allPermissions->pluck('id')->toArray());
                break;
                
            case 'branch_manager':
                // Branch manager gets most permissions except user management
                $permissions = $allPermissions->whereNotIn('module', ['users', 'branches'])->pluck('id')->toArray();
                $role->permissions()->sync($permissions);
                break;
                
            case 'data_entry_officer':
                // Data entry officer gets CRUD on farmers, loans, produce
                $permissions = $allPermissions->whereIn('module', ['farmers', 'loans', 'produce'])->pluck('id')->toArray();
                $role->permissions()->sync($permissions);
                break;
                
            case 'accountant':
                // Accountant gets financial and employee modules
                $permissions = $allPermissions->whereIn('module', ['employees', 'reports'])->pluck('id')->toArray();
                $role->permissions()->sync($permissions);
                break;
                
            case 'auditor':
                // Auditor gets only view permissions
                $permissions = $allPermissions->where('name', 'like', '%.view')->pluck('id')->toArray();
                $permissions = array_merge($permissions, $allPermissions->where('module', 'reports')->pluck('id')->toArray());
                $role->permissions()->sync($permissions);
                break;
        }
    }
}