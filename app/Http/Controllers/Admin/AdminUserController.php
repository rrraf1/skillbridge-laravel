<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminUserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AdminUserController extends Controller
{
    public const ROLES = [
        'student' => 'Siswa',
        'school' => 'Sekolah',
        'company' => 'Perusahaan',
        'admin' => 'Admin',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $role = trim((string) $request->query('role', ''));

        $users = User::query()
            ->with('roles:id,name')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('username', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->when(array_key_exists($role, self::ROLES), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => self::ROLES,
            'search' => $search,
            'selectedRole' => $role,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => self::ROLES,
        ]);
    }

    public function store(AdminUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $user = DB::transaction(function () use ($validated) {
                $created = User::create([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                    'password' => Hash::make($validated['password']),
                    'email_verified_at' => now(),
                ]);

                $created->syncRoles([$validated['role']]);

                return $created;
            });

            return redirect()
                ->route('admin.users.index')
                ->with('success', "Pengguna {$user->name} berhasil ditambahkan.");
        } catch (Throwable $e) {
            Log::error('Gagal membuat pengguna oleh admin: '.$e->getMessage());

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Terjadi kesalahan saat menambahkan pengguna.');
        }
    }

    public function edit(User $user): View
    {
        $user->load('roles:id,name');

        return view('admin.users.edit', [
            'managedUser' => $user,
            'roles' => self::ROLES,
        ]);
    }

    public function update(AdminUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $actingAdmin = $request->user();

        if ($actingAdmin->is($user) && $validated['role'] !== 'admin') {
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Anda tidak dapat mencabut peran admin dari akun Anda sendiri.');
        }

        try {
            DB::transaction(function () use ($user, $validated) {
                $payload = [
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'role' => $validated['role'],
                ];

                if (filled($validated['password'] ?? null)) {
                    $payload['password'] = Hash::make($validated['password']);
                }

                $user->update($payload);
                $user->syncRoles([$validated['role']]);
            });

            return redirect()
                ->route('admin.users.index')
                ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui pengguna oleh admin: '.$e->getMessage());

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Terjadi kesalahan saat memperbarui pengguna.');
        }
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        try {
            $avatarPath = $user->avatar_path;
            $name = $user->name;

            DB::transaction(function () use ($user) {
                $user->delete();
            });

            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }

            return redirect()
                ->route('admin.users.index')
                ->with('success', "Pengguna {$name} berhasil dihapus.");
        } catch (Throwable $e) {
            Log::error('Gagal menghapus pengguna oleh admin: '.$e->getMessage());

            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki data terkait.');
        }
    }
}
