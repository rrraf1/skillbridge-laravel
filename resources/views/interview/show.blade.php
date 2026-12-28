@extends('layouts.app')

@section('title', 'Sesi Simulasi Wawancara — SkillBridge SMK')

@section('content')
<div class="container py-4" id="interview-runner" data-total="{{ count($questions) }}">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm mb-3">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="fw-bold small mb-0">Simulasi Wawancara ({{ $session->major }})</p>
                        <p class="small text-secondary mb-0">
                            Pertanyaan <strong id="step-current">1</strong> dari {{ count($questions) }} &bull;
                            Terisi <strong data-filled>0</strong> / {{ count($questions) }}
                        </p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary-emphasis">+{{ \App\Services\GamificationService::XP_INTERVIEW }} XP</span>
                </div>
            </div>

            <form id="interview-form" method="POST" action="{{ route('interview.submit', $session) }}">
                @csrf

                @foreach ($questions as $index => $question)
                    <div class="card shadow-sm mb-3 {{ $loop->first ? '' : 'd-none' }}" data-pane>
                        <div class="card-body p-4">
                            <p class="small text-secondary mb-1">Pertanyaan {{ $loop->iteration }} dari {{ count($questions) }}</p>
                            <h2 class="h5 fw-bold mb-3">{{ $question }}</h2>

                            <div class="mb-2">
                                <label for="answer-{{ $index }}" class="form-label small fw-semibold">Jawaban Anda</label>
                                <textarea
                                    id="answer-{{ $index }}"
                                    name="answers[{{ $index }}]"
                                    rows="6"
                                    maxlength="3000"
                                    class="form-control"
                                    placeholder="Tuliskan jawaban Anda secara runtut, sertakan langkah teknis atau contoh nyata..."
                                    data-answer-input="{{ $index }}">{{ old("answers.$index") }}</textarea>
                            </div>
                            <div class="d-flex justify-content-between small text-secondary">
                                <span>Tips: Jelaskan minimal {{ \App\Services\InterviewService::MIN_STRONG_LENGTH }} karakter agar poin teknis terbaca jelas.</span>
                                <span><strong data-char-count="{{ $index }}">0</strong> karakter</span>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($questions as $index => $question)
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-go="{{ $index }}">
                                    Pertanyaan {{ $loop->iteration }}
                                </button>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-light" id="btn-prev" data-step="-1">Sebelumnya</button>
                            <button type="button" class="btn btn-dark" id="btn-next" data-step="1">Berikutnya</button>
                            <button type="button" class="btn btn-success d-none" id="btn-finish"
                                    data-bs-toggle="modal" data-bs-target="#submitInterviewModal">
                                Selesai &amp; Evaluasi
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="submitInterviewModal" tabindex="-1" aria-labelledby="submitInterviewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="submitInterviewModalTitle">Kirim jawaban simulasi?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Anda telah mengisi <strong data-filled>0</strong> dari {{ count($questions) }} pertanyaan.
                Setelah dikirim, jawaban akan dinilai dan tidak dapat diubah lagi.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Periksa Lagi</button>
                <button type="button" class="btn btn-success" id="btn-confirm-submit">Ya, Kirim Sekarang</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const runner = document.getElementById('interview-runner');
    if (!runner) return;

    const panes = Array.from(runner.querySelectorAll('[data-pane]'));
    const navButtons = Array.from(runner.querySelectorAll('[data-go]'));
    const inputs = Array.from(runner.querySelectorAll('[data-answer-input]'));
    const stepCurrent = document.getElementById('step-current');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnFinish = document.getElementById('btn-finish');
    const btnConfirm = document.getElementById('btn-confirm-submit');
    const form = document.getElementById('interview-form');

    let current = 0;

    function updateStats() {
        let filled = 0;
        inputs.forEach((el, idx) => {
            const len = el.value.trim().length;
            const counter = runner.querySelector(`[data-char-count="${idx}"]`);
            if (counter) counter.textContent = len;
            if (len > 0) filled++;

            const navBtn = navButtons[idx];
            if (navBtn) {
                navBtn.classList.toggle('btn-outline-success', len > 0 && idx !== current);
                navBtn.classList.toggle('btn-outline-secondary', len === 0 && idx !== current);
            }
        });
        document.querySelectorAll('[data-filled]').forEach((el) => { el.textContent = filled; });
    }

    function render(index) {
        current = Math.max(0, Math.min(panes.length - 1, index));
        panes.forEach((pane, idx) => pane.classList.toggle('d-none', idx !== current));
        navButtons.forEach((btn, idx) => {
            btn.classList.toggle('btn-primary', idx === current);
            if (idx === current) {
                btn.classList.remove('btn-outline-secondary', 'btn-outline-success');
            }
        });
        if (stepCurrent) stepCurrent.textContent = current + 1;

        btnPrev.disabled = current === 0;
        const isLast = current === panes.length - 1;
        btnNext.classList.toggle('d-none', isLast);
        btnFinish.classList.toggle('d-none', !isLast);
        updateStats();
    }

    btnPrev.addEventListener('click', () => render(current - 1));
    btnNext.addEventListener('click', () => render(current + 1));
    navButtons.forEach((btn) => btn.addEventListener('click', () => render(Number(btn.dataset.go))));
    inputs.forEach((el) => el.addEventListener('input', updateStats));
    btnConfirm?.addEventListener('click', () => form.submit());

    render(0);
});
</script>
@endpush