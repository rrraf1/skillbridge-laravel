<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminRolePermissionRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

class AdminRoleController extends Controller
{
    /**
     * Permission inti yang tidak boleh dicabut dari role admin agar tidak mengunci akses admin.
     */
    public const PROTECTED_ADMIN_PERMISSIONS = [
        'view admin dashboard',
        'manage users',
        'manage roles',
    ];

    public function index(): View
    {
        $roles = Role::query()
            ->with('permissions:id,name')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $permissions = Permission::query()
            ->orderBy('name')
            ->get();

        return view('admin.roles.index', [
            'roles' => $roles,
            'permissions' => $permissions,
            'protectedAdminPermissions' => self::PROTECTED_ADMIN_PERMISSIONS,
        ]);
    }

    public function update(AdminRolePermissionRequest $request, Role $role): RedirectResponse
    {
        $selectedPermissions = collect($request->validated('permissions', []))
            ->filter()
            ->unique()
            ->values();

        if ($role->name === 'admin') {
            $missingCore = collect(self::PROTECTED_ADMIN_PERMISSIONS)
                ->diff($selectedPermissions);

            if ($missingCore->isNotEmpty()) {
                return redirect()
                    ->route('admin.roles.index')
                    ->with('error', 'Permission inti peran admin ('.implode(', ', self::PROTECTED_ADMIN_PERMISSIONS).') tidak dapat dicabut.');
            }
        }

        try {
            DB::transaction(function () use ($role, $selectedPermissions) {
                $role->syncPermissions($selectedPermissions->all());
            });

            app()[PermissionRegistrar::class]->forgetCachedPermissions();

            return redirect()
                ->route('admin.roles.index')
                ->with('success', "Permission untuk peran {$role->name} berhasil diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui permission role: '.$e->getMessage());

            return redirect()
                ->route('admin.roles.index')
                ->with('error', 'Terjadi kesalahan saat menyimpan permission peran.');
        }
    }
}
