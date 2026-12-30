<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminBadgeRequest;
use App\Http\Requests\Admin\AdminLearningModuleRequest;
use App\Models\Badge;
use App\Models\LearningModule;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminMasterDataController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab') === 'badges' ? 'badges' : 'modules';
        $search = trim((string) $request->query('q', ''));
        $major = trim((string) $request->query('major', ''));

        $modules = LearningModule::query()
            ->withCount('missions')
            ->when($tab === 'modules' && $search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('skill', 'like', $like);
                });
            })
            ->when($tab === 'modules' && in_array($major, ['RPL', 'TKJ'], true), function ($query) use ($major) {
                $query->where('major', $major);
            })
            ->orderBy('major')
            ->orderBy('order_index')
            ->paginate(10, ['*'], 'modules_page')
            ->withQueryString();

        $badges = Badge::query()
            ->withCount('userBadges')
            ->when($tab === 'badges' && $search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('requirement_type', 'like', $like);
                });
            })
            ->orderBy('id')
            ->paginate(10, ['*'], 'badges_page')
            ->withQueryString();

        return view('admin.master.index', [
            'tab' => $tab,
            'search' => $search,
            'selectedMajor' => $major,
            'modules' => $modules,
            'badges' => $badges,
        ]);
    }

    // --------------------------------------------------------- Learning Modules

    public function createModule(): View
    {
        return view('admin.master.modules.create');
    }

    public function storeModule(AdminLearningModuleRequest $request): RedirectResponse
    {
        try {
            $module = DB::transaction(fn () => LearningModule::create($request->validated()));

            return redirect()
                ->route('admin.master.index', ['tab' => 'modules'])
                ->with('success', "Modul belajar \"{$module->title}\" berhasil ditambahkan.");
        } catch (Throwable $e) {
            Log::error('Gagal menambahkan modul belajar: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan modul belajar.');
        }
    }

    public function editModule(LearningModule $module): View
    {
        return view('admin.master.modules.edit', [
            'module' => $module,
        ]);
    }

    public function updateModule(AdminLearningModuleRequest $request, LearningModule $module): RedirectResponse
    {
        try {
            DB::transaction(fn () => $module->update($request->validated()));

            return redirect()
                ->route('admin.master.index', ['tab' => 'modules'])
                ->with('success', "Modul belajar \"{$module->title}\" berhasil diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui modul belajar: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui modul belajar.');
        }
    }

    public function destroyModule(LearningModule $module): RedirectResponse
    {
        try {
            $title = $module->title;
            DB::transaction(fn () => $module->delete());

            return redirect()
                ->route('admin.master.index', ['tab' => 'modules'])
                ->with('success', "Modul belajar \"{$title}\" berhasil dihapus.");
        } catch (Throwable $e) {
            Log::error('Gagal menghapus modul belajar: '.$e->getMessage());

            return redirect()
                ->route('admin.master.index', ['tab' => 'modules'])
                ->with('error', 'Modul belajar tidak dapat dihapus karena masih memiliki data terkait.');
        }
    }

    // ------------------------------------------------------------------- Badges

    public function createBadge(): View
    {
        return view('admin.master.badges.create');
    }

    public function storeBadge(AdminBadgeRequest $request): RedirectResponse
    {
        try {
            $badge = DB::transaction(fn () => Badge::create($request->validated()));

            return redirect()
                ->route('admin.master.index', ['tab' => 'badges'])
                ->with('success', "Badge \"{$badge->name}\" berhasil ditambahkan.");
        } catch (Throwable $e) {
            Log::error('Gagal menambahkan badge: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan badge.');
        }
    }

    public function editBadge(Badge $badge): View
    {
        return view('admin.master.badges.edit', [
            'badge' => $badge,
        ]);
    }

    public function updateBadge(AdminBadgeRequest $request, Badge $badge): RedirectResponse
    {
        try {
            DB::transaction(fn () => $badge->update($request->validated()));

            return redirect()
                ->route('admin.master.index', ['tab' => 'badges'])
                ->with('success', "Badge \"{$badge->name}\" berhasil diperbarui.");
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui badge: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui badge.');
        }
    }

    public function destroyBadge(Badge $badge): RedirectResponse
    {
        try {
            $name = $badge->name;
            DB::transaction(fn () => $badge->delete());

            return redirect()
                ->route('admin.master.index', ['tab' => 'badges'])
                ->with('success', "Badge \"{$name}\" berhasil dihapus.");
        } catch (Throwable $e) {
            Log::error('Gagal menghapus badge: '.$e->getMessage());

            return redirect()
                ->route('admin.master.index', ['tab' => 'badges'])
                ->with('error', 'Badge tidak dapat dihapus karena masih memiliki data terkait.');
        }
    }
}
