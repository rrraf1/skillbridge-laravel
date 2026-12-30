<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\User;
use App\Notifications\ApplicationStatusChangedNotification;
use App\Notifications\NewJobApplicationNotification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JobApplicationService
{
    private const STATUS_TRANSITIONS = [
        'submitted' => ['reviewed', 'rejected'],
        'reviewed' => ['interviewing', 'rejected'],
        'interviewing' => ['hired', 'rejected'],
    ];

    public function nextStatuses(string $status): array
    {
        return self::STATUS_TRANSITIONS[$status] ?? [];
    }

    public function apply(User $student, JobVacancy $vacancy, ?string $coverLetter): JobApplication
    {
        try {
            $application = DB::transaction(function () use ($student, $vacancy, $coverLetter) {
                $student->loadMissing(['cv', 'studentProfile']);

                if (! $student->cv) {
                    throw ValidationException::withMessages([
                        'cv' => 'Simpan CV terlebih dahulu sebelum melamar pekerjaan.',
                    ]);
                }

                if (! $vacancy->is_active || ($vacancy->deadline_at && $vacancy->deadline_at->isBefore(today()))) {
                    throw ValidationException::withMessages([
                        'vacancy' => 'Lowongan ini sudah tidak menerima lamaran.',
                    ]);
                }

                $major = $student->studentProfile?->major;
                if ($vacancy->major_required !== 'all' && $vacancy->major_required !== $major) {
                    throw ValidationException::withMessages([
                        'vacancy' => 'Jurusan Anda tidak sesuai dengan lowongan ini.',
                    ]);
                }

                if ($student->jobApplications()->where('job_vacancy_id', $vacancy->id)->exists()) {
                    throw ValidationException::withMessages([
                        'application' => 'Anda sudah pernah melamar lowongan ini.',
                    ]);
                }

                return $student->jobApplications()->create([
                    'job_vacancy_id' => $vacancy->id,
                    'cv_id' => $student->cv->id,
                    'status' => 'submitted',
                    'cover_letter' => $coverLetter,
                    'applied_at' => now(),
                ]);
            });
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'application' => 'Anda sudah pernah melamar lowongan ini.',
            ]);
        }

        // Kirim notifikasi setelah transaksi database berhasil commit.
        $application->loadMissing(['user.studentProfile', 'jobVacancy.company.user']);
        $companyUser = $application->jobVacancy?->company?->user;

        if ($companyUser) {
            $companyUser->notify(new NewJobApplicationNotification($application));
        }

        return $application;
    }

    public function withdraw(JobApplication $application): void
    {
        DB::transaction(function () use ($application) {
            $lockedApplication = JobApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            if (! in_array($lockedApplication->status, ['submitted', 'reviewed', 'interviewing'], true)) {
                throw ValidationException::withMessages([
                    'application' => 'Lamaran dengan status ini tidak dapat dibatalkan.',
                ]);
            }

            $lockedApplication->update(['status' => 'withdrawn']);
        });
    }

    public function updateStatus(JobApplication $application, string $status, ?string $reviewerNotes): void
    {
        [$updatedApplication, $previousStatus] = DB::transaction(function () use ($application, $status, $reviewerNotes) {
            $lockedApplication = JobApplication::query()
                ->lockForUpdate()
                ->findOrFail($application->id);

            if (! in_array($status, $this->nextStatuses($lockedApplication->status), true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status lamaran ini tidak diperbolehkan.',
                ]);
            }

            $oldStatus = $lockedApplication->status;

            $lockedApplication->update([
                'status' => $status,
                'reviewer_notes' => $reviewerNotes,
                'reviewed_at' => $lockedApplication->reviewed_at ?? now(),
            ]);

            return [$lockedApplication, $oldStatus];
        });

        // Kirim notifikasi setelah transaksi database berhasil commit.
        $updatedApplication->loadMissing(['user', 'jobVacancy.company']);

        if ($updatedApplication->user) {
            $updatedApplication->user->notify(
                new ApplicationStatusChangedNotification($updatedApplication, $previousStatus)
            );
        }
    }
}
