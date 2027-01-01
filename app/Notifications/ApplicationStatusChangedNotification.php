<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChangedNotification extends Notification
{
    private const STATUS_LABELS = [
        'submitted' => 'Diajukan',
        'reviewed' => 'Ditinjau',
        'interviewing' => 'Wawancara',
        'hired' => 'Diterima',
        'rejected' => 'Ditolak',
        'withdrawn' => 'Ditarik',
    ];

    public function __construct(
        public readonly JobApplication $application,
        public readonly string $previousStatus,
    ) {
        $this->application->loadMissing([
            'user',
            'jobVacancy.company',
        ]);
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $vacancy = $this->application->jobVacancy;
        $companyName = $vacancy?->company?->company_name ?? 'Perusahaan';
        $title = $vacancy?->title ?? 'Lowongan';
        $oldLabel = self::STATUS_LABELS[$this->previousStatus] ?? $this->previousStatus;
        $newLabel = self::STATUS_LABELS[$this->application->status] ?? $this->application->status;
        $notes = $this->application->reviewer_notes;

        return (new MailMessage)
            ->subject("Status Lamaran Diperbarui: {$title}")
            ->greeting("Halo, {$notifiable->name}!")
            ->line("Status lamaran Anda untuk posisi **{$title}** di **{$companyName}** telah diperbarui.")
            ->line("Perubahan status: {$oldLabel} → {$newLabel}")
            ->lineIf(filled($notes), "Catatan reviewer: {$notes}")
            ->action('Lihat Detail Lamaran', route('jobs.show', $this->application->job_vacancy_id))
            ->line('Terima kasih telah menggunakan SkillBridge SMK.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $vacancy = $this->application->jobVacancy;
        $companyName = $vacancy?->company?->company_name ?? 'Perusahaan';
        $newLabel = self::STATUS_LABELS[$this->application->status] ?? $this->application->status;

        return [
            'type' => 'application_status_changed',
            'application_id' => $this->application->id,
            'vacancy_id' => $vacancy?->id,
            'vacancy_title' => $vacancy?->title,
            'company_name' => $companyName,
            'previous_status' => $this->previousStatus,
            'new_status' => $this->application->status,
            'reviewer_notes' => $this->application->reviewer_notes,
            'message' => "Status lamaran {$vacancy?->title} di {$companyName} diperbarui menjadi {$newLabel}.",
            'url' => route('jobs.show', $this->application->job_vacancy_id),
        ];
    }
}
