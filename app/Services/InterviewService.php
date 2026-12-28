<?php

namespace App\Services;

use App\Models\InterviewSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InterviewService
{
    public const MIN_STRONG_LENGTH = 25;

    /**
     * Daftar 3 pertanyaan simulasi wawancara per jurusan.
     *
     * @return array<int, string>
     */
    public function questionsForMajor(string $major): array
    {
        return match (strtoupper($major)) {
            'TKJ' => [
                'Langkah troubleshooting apa yang Anda lakukan secara berurutan ketika komputer klien menampilkan status "No Internet Access"?',
                'Jelaskan perbedaan utama antara Switch dan Router serta posisi masing-masing pada model OSI Layer.',
                'Bagaimana cara Anda membagi subnet jaringan Kelas C (192.168.10.0/24) agar setiap subnet dapat menampung minimal 30 host aktif?',
            ],
            default => [
                'Bagaimana cara Anda mengelola state pada aplikasi web modern agar komponen tetap terstruktur dan mudah dirawat?',
                'Ceritakan pendekatan Anda dalam melakukan debugging proses asynchronous di JavaScript (seperti Promise atau async/await) saat data gagal dimuat.',
                'Jelaskan alur kerja Git yang biasa Anda gunakan saat berkolaborasi dalam tim, mulai dari membuat branch hingga menyelesaikan merge conflict.',
            ],
        };
    }

    /**
     * Mulai sesi baru sesuai jurusan siswa, atau lanjutkan sesi yang masih berjalan.
     */
    public function start(User $user): InterviewSession
    {
        $major = $user->studentProfile?->major ?? 'RPL';

        $open = InterviewSession::query()
            ->where('user_id', $user->id)
            ->where('major', $major)
            ->where('status', 'in_progress')
            ->latest('id')
            ->first();

        return $open ?? InterviewSession::create([
            'user_id' => $user->id,
            'major' => $major,
            'status' => 'in_progress',
            'questions' => $this->questionsForMajor($major),
            'answers' => [],
        ]);
    }

    /**
     * Evaluasi rule-based dan simpan hasil secara atomik + idempoten.
     *
     * @param  array<int|string, string|null>  $rawAnswers
     */
    public function submit(InterviewSession $session, array $rawAnswers): InterviewSession
    {
        return DB::transaction(function () use ($session, $rawAnswers) {
            $locked = InterviewSession::query()
                ->whereKey($session->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === 'completed') {
                return $locked;
            }

            $questions = array_values($locked->questions ?? []);
            $answers = [];
            $questionFeedback = [];
            $scores = [];

            foreach ($questions as $index => $question) {
                $answerText = trim((string) ($rawAnswers[$index] ?? ''));
                $score = $this->scoreAnswer($answerText);

                $answers[$index] = $answerText;
                $scores[] = $score;

                $questionFeedback[] = [
                    'index' => $index,
                    'question' => $question,
                    'answer' => $answerText,
                    'char_count' => mb_strlen($answerText),
                    'score' => $score,
                    'remark' => $this->remarkForScore($score),
                ];
            }

            $overallScore = count($scores) > 0
                ? round(array_sum($scores) / count($scores), 2)
                : 0.0;

            $locked->update([
                'status' => 'completed',
                'answers' => $answers,
                'overall_score' => $overallScore,
                'feedback_data' => [
                    'evaluation_method' => 'rule_based',
                    'question_scores' => $questionFeedback,
                    'soft_skill_analysis' => $this->softSkillAnalysis($overallScore),
                    'hard_skill_analysis' => $this->hardSkillAnalysis($overallScore, $locked->major),
                    'suggestions' => $this->suggestionsForScore($overallScore),
                ],
                'completed_at' => now(),
            ]);

            return $locked->fresh();
        });
    }

    /**
     * Penilaian berbasis panjang jawaban:
     * - kosong        => 0
     * - < 25 karakter => 40–60
     * - >= 25 karakter => 80–95
     */
    public function scoreAnswer(string $answer): int
    {
        $length = mb_strlen(trim($answer));

        if ($length === 0) {
            return 0;
        }

        if ($length < self::MIN_STRONG_LENGTH) {
            return random_int(40, 60);
        }

        return random_int(80, 95);
    }

    public function scoreLabel(float $score): string
    {
        return match (true) {
            $score >= 80 => 'Sangat Baik',
            $score >= 60 => 'Cukup Baik',
            default => 'Perlu Latihan Lagi',
        };
    }

    private function remarkForScore(int $score): string
    {
        return match (true) {
            $score === 0 => 'Jawaban kosong. Usahakan selalu memberikan respons terstruktur walau singkat.',
            $score < 70 => 'Jawaban masih terlalu singkat. Tambahkan alasan teknis atau contoh kasus nyata.',
            default => 'Penjelasan cukup terperinci dan menunjukkan alur berpikir yang jelas.',
        };
    }

    private function softSkillAnalysis(float $score): string
    {
        return match (true) {
            $score >= 80 => 'Komunikasi tertulis tersampaikan dengan runtut dan percaya diri. Jawaban mudah diikuti oleh pewawancara.',
            $score >= 60 => 'Poin utama mulai terlihat, namun perlu penguatan struktur kalimat agar pesan tersampaikan lebih meyakinkan.',
            default => 'Jawaban masih terlalu ringkas atau kosong sehingga pewawancara sulit menilai gaya komunikasi dan inisiatif Anda.',
        };
    }

    private function hardSkillAnalysis(float $score, string $major): string
    {
        $domain = strtoupper($major) === 'TKJ'
            ? 'jaringan, perangkat OSI, dan subnetting'
            : 'pengembangan web, debugging async, dan kolaborasi Git';

        return match (true) {
            $score >= 80 => "Pemahaman konsep dasar {$domain} tersampaikan dengan baik dan cukup elaboratif.",
            $score >= 60 => "Dasar {$domain} sudah disentuh, tetapi masih perlu penyebutan langkah teknis yang lebih spesifik.",
            default => "Uraian teknis terkait {$domain} belum memadai. Tinjau kembali materi modul di Akademi Belajar sebelum mencoba ulang.",
        };
    }

    /** @return array<int, string> */
    private function suggestionsForScore(float $score): array
    {
        if ($score >= 80) {
            return [
                'Pertahankan struktur jawaban menggunakan pola STAR (Situation, Task, Action, Result) saat wawancara langsung.',
                'Sertakan metrik atau hasil nyata dari proyek portofolio Anda untuk memperkuat kredibilitas.',
                'Latih intonasi dan kontak mata agar penyampaian lisan sama baiknya dengan jawaban tertulis ini.',
            ];
        }

        if ($score >= 60) {
            return [
                'Perpanjang penjelasan minimal 2–3 kalimat untuk setiap pertanyaan agar konteks teknisnya jelas.',
                'Tambahkan contoh nyata dari pengalaman praktik lab, PKL, atau tugas akhir SMK Anda.',
                'Ulangi simulasi sekali lagi sambil merujuk kembali konsep inti di Akademi Belajar.',
            ];
        }

        return [
            'Jangan biarkan jawaban kosong; mulai dengan definisi singkat lalu sebutkan langkah penyelesaian yang Anda ketahui.',
            'Pelajari ulang modul sesuai jurusan Anda di Akademi Belajar untuk memperkuat kosa kata teknis.',
            'Biasakan menulis poin-poin utama terlebih dahulu sebelum menyusun jawaban lengkap.',
        ];
    }
}