<?php

namespace App\Http\Controllers;

use App\Http\Requests\PortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $portfolios = $request->user()
            ->portfolios()
            ->latest()
            ->latest('id')
            ->paginate(9);

        return view('portfolio.index', [
            'portfolios' => $portfolios,
        ]);
    }

    public function create(): View
    {
        return view('portfolio.create');
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $newImagePath = null;

        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('portfolios', 'public');
            }

            $request->user()->portfolios()->create([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'tech_stack' => $validated['tech_stack'] ?? [],
                'project_url' => $validated['project_url'] ?? null,
                'repo_url' => $validated['repo_url'] ?? null,
                'image_path' => $newImagePath,
            ]);

            DB::commit();

            return redirect()
                ->route('portfolio.index')
                ->with('success', 'Proyek portofolio berhasil ditambahkan.');
        } catch (Throwable $e) {
            DB::rollBack();

            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            Log::error('Gagal menambah portofolio: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan proyek portofolio.');
        }
    }

    public function edit(Request $request, Portfolio $portfolio): View
    {
        $this->authorizePortfolio($request, $portfolio);

        return view('portfolio.edit', [
            'portfolio' => $portfolio,
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $this->authorizePortfolio($request, $portfolio);

        $validated = $request->validated();
        $newImagePath = null;
        $oldImagePath = $portfolio->image_path;

        DB::beginTransaction();
        try {
            if ($request->hasFile('image')) {
                $newImagePath = $request->file('image')->store('portfolios', 'public');
            }

            $portfolio->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'tech_stack' => $validated['tech_stack'] ?? [],
                'project_url' => $validated['project_url'] ?? null,
                'repo_url' => $validated['repo_url'] ?? null,
                'image_path' => $newImagePath ?? $oldImagePath,
            ]);

            DB::commit();

            if ($newImagePath && $oldImagePath) {
                Storage::disk('public')->delete($oldImagePath);
            }

            return redirect()
                ->route('portfolio.index')
                ->with('success', 'Proyek portofolio berhasil diperbarui.');
        } catch (Throwable $e) {
            DB::rollBack();

            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            Log::error('Gagal memperbarui portofolio: '.$e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui proyek portofolio.');
        }
    }

    public function destroyImage(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->authorizePortfolio($request, $portfolio);

        $oldImagePath = $portfolio->image_path;

        if ($oldImagePath) {
            $portfolio->update(['image_path' => null]);
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('portfolio.edit', $portfolio)
            ->with('success', 'Gambar proyek berhasil dihapus.');
    }

    public function destroy(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->authorizePortfolio($request, $portfolio);

        $imagePath = $portfolio->image_path;
        $portfolio->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('portfolio.index')
            ->with('success', 'Proyek portofolio berhasil dihapus.');
    }

    private function authorizePortfolio(Request $request, Portfolio $portfolio): void
    {
        abort_unless(
            $portfolio->user_id === $request->user()->id,
            403,
            'Anda tidak berhak mengakses portofolio ini.'
        );
    }
}