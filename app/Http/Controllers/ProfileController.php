<?php

    namespace App\Http\Controllers;

    use App\Http\Requests\UpdateCompanyProfileRequest;
    use App\Http\Requests\UpdateSchoolProfileRequest;
    use App\Http\Requests\UpdateStudentProfileRequest;
    use App\Models\SchoolProfile;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\View\View;

    class ProfileController extends Controller
    {
        public function edit(Request $request): View
        {
            $user = $request->user()->load(['studentProfile', 'schoolProfile', 'companyProfile']);
            $schools = SchoolProfile::orderBy('school_name')->get(['id', 'school_name', 'city']);

            return view('profile.edit', compact('user', 'schools'));
        }

        public function updateStudent(UpdateStudentProfileRequest $request): RedirectResponse
        {
            $user = $request->user();
            $validated = $request->validated();
            $newAvatarPath = null;
            $oldAvatarPath = $user->avatar_path;

            DB::beginTransaction();
            try {
                if ($request->hasFile('avatar')) {
                    $newAvatarPath = $request->file('avatar')->store('avatars', 'public');
                }

                $user->update([
                    'name' => $validated['name'],
                    'avatar_path' => $newAvatarPath ?? $oldAvatarPath,
                ]);

                $user->studentProfile()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'school_id' => $validated['school_id'] ?? null,
                        'major' => $validated['major'],
                        'province' => $validated['province'],
                        'city' => $validated['city'],
                        'skills' => $validated['skills'] ?? [],
                        'bio' => $validated['bio'] ?? null,
                        'employment_status' => $validated['employment_status'],
                    ]
                );

                DB::commit();

                if ($newAvatarPath && $oldAvatarPath) {
                    Storage::disk('public')->delete($oldAvatarPath);
                }

                return redirect()->route('profile.edit')->with('success', 'Profil siswa berhasil diperbarui.');
            } catch (\Throwable $e) {
                DB::rollBack();
                if ($newAvatarPath) {
                    Storage::disk('public')->delete($newAvatarPath);
                }
                Log::error('Gagal memperbarui profil siswa: '.$e->getMessage());

                return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan profil siswa.');
            }
        }

        public function updateSchool(UpdateSchoolProfileRequest $request): RedirectResponse
        {
            $user = $request->user();
            $validated = $request->validated();
            $newAvatarPath = null;
            $oldAvatarPath = $user->avatar_path;

            DB::beginTransaction();
            try {
                if ($request->hasFile('avatar')) {
                    $newAvatarPath = $request->file('avatar')->store('avatars', 'public');
                }

                $user->update([
                    'name' => $validated['name'],
                    'avatar_path' => $newAvatarPath ?? $oldAvatarPath,
                ]);

                $user->schoolProfile()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'school_name' => $validated['school_name'],
                        'npsn' => $validated['npsn'] ?? null,
                        'province' => $validated['province'],
                        'city' => $validated['city'],
                        'address' => $validated['address'] ?? null,
                        'phone' => $validated['phone'] ?? null,
                    ]
                );

                DB::commit();

                if ($newAvatarPath && $oldAvatarPath) {
                    Storage::disk('public')->delete($oldAvatarPath);
                }

                return redirect()->route('profile.edit')->with('success', 'Profil sekolah berhasil diperbarui.');
            } catch (\Throwable $e) {
                DB::rollBack();
                if ($newAvatarPath) {
                    Storage::disk('public')->delete($newAvatarPath);
                }
                Log::error('Gagal memperbarui profil sekolah: '.$e->getMessage());

                return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan profil sekolah.');
            }
        }

        public function updateCompany(UpdateCompanyProfileRequest $request): RedirectResponse
        {
            $user = $request->user();
            $validated = $request->validated();
            $newAvatarPath = null;
            $oldAvatarPath = $user->avatar_path;

            DB::beginTransaction();
            try {
                if ($request->hasFile('avatar')) {
                    $newAvatarPath = $request->file('avatar')->store('avatars', 'public');
                }

                $user->update([
                    'name' => $validated['name'],
                    'avatar_path' => $newAvatarPath ?? $oldAvatarPath,
                ]);

                $user->companyProfile()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'company_name' => $validated['company_name'],
                        'industry' => $validated['industry'],
                        'province' => $validated['province'] ?? null,
                        'city' => $validated['city'] ?? null,
                        'location' => $validated['location'],
                        'description' => $validated['description'] ?? null,
                        'website' => $validated['website'] ?? null,
                    ]
                );

                DB::commit();

                if ($newAvatarPath && $oldAvatarPath) {
                    Storage::disk('public')->delete($oldAvatarPath);
                }

                return redirect()->route('profile.edit')->with('success', 'Profil perusahaan berhasil diperbarui.');
            } catch (\Throwable $e) {
                DB::rollBack();
                if ($newAvatarPath) {
                    Storage::disk('public')->delete($newAvatarPath);
                }
                Log::error('Gagal memperbarui profil perusahaan: '.$e->getMessage());

                return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan profil perusahaan.');
            }
        }

        public function destroyAvatar(Request $request): RedirectResponse
        {
            $user = $request->user();

            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
                $user->update(['avatar_path' => null]);
            }

            return redirect()->route('profile.edit')->with('success', 'Foto profil berhasil dihapus.');
        }
    }