<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewJobApplicationNotification extends Notification
{
    public function __construct(
        public readonly JobApplication $application,
    ) {
        $this->application->loadMissing([
            'user.studentProfile',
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
        $applicant = $this->application->user;
        $major = $applicant?->studentProfile?->major ?? '-';
        $vacancy = $this->application->jobVacancy;
        $title = $vacancy?->title ?? 'Lowongan';

        return (new MailMessage)
            ->subject("Lamaran Baru: {$title}")
            ->greeting("Halo, {$notifiable->name}!")
            ->line("Ada pelamar baru untuk lowongan **{$title}**.")
            ->line("Nama pelamar: {$applicant?->name} (Jurusan {$major})")
            ->line('Waktu melamar: '.($this->application->applied_at?->format('d M Y, H:i') ?? now()->format('d M Y, H:i')))
            ->action('Tinjau Lamaran', route('company.applications.show', $this->application))
            ->line('Silakan masuk ke SkillBridge SMK untuk melihat CV dan menindaklanjuti kandidat.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $applicant = $this->application->user;
        $vacancy = $this->application->jobVacancy;

        return [
            'type' => 'new_job_application',
            'application_id' => $this->application->id,
            'vacancy_id' => $vacancy?->id,
            'vacancy_title' => $vacancy?->title,
            'applicant_id' => $applicant?->id,
            'applicant_name' => $applicant?->name,
            'message' => "{$applicant?->name} melamar lowongan {$vacancy?->title}.",
            'url' => route('company.applications.show', $this->application),
        ];
    }
}
