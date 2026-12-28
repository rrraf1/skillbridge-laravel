@extends('layouts.app')

@section('title', $attempt->assessment->title.' — SkillBridge SMK')

@section('content')
<div class="container py-4" id="assessment-runner" data-total="{{ $questions->count() }}" data-remaining="{{ (int) $remainingSeconds }}">
    <div class="row justify-content-center">
        <div class="col-lg-8">

           <div class="card sticky-top shadow-sm mb-3">
    <div class="card-body py-2 d-flex align-items-center justify-content-between gap-3">
        <div class="text-truncate">
            <p class="fw-bold small mb-0 text-truncate">{{ $attempt->assessment->title }}</p>
            <p class="small text-secondary mb-0">Terjawab <strong data-answered>0</strong> / {{ $questions->count() }}</p>
        </div>
        <span id="timer" class="badge text-bg-dark fs-6 font-monospace">--:--</span>
    </div>
</div>

            <form id="assessment-form" method="POST" action="{{ route('assessment.submit', $attempt) }}">
                @csrf

                @foreach ($questions as $question)
                    <div class="card shadow-sm mb-3 {{ $loop->first ? '' : 'd-none' }}" data-pane>
                        <div class="card-body p-4">
                            <span class="badge bg-primary-subtle text-primary-emphasis">{{ $question->skill_tested }}</span>
                            <p class="small text-secondary mt-3 mb-1">Soal {{ $loop->iteration }} dari {{ $questions->count() }}</p>
                            <h2 class="h5 fw-bold mb-4">{{ $question->question_text }}</h2>

                            <div class="list-group">
                                @foreach ($question->options as $i => $option)
                                    <label class="list-group-item list-group-item-action d-flex gap-3">
                                        <input class="form-check-input flex-shrink-0 mt-1" type="radio"
                                               name="answers[{{ $question->id }}]" value="{{ $i }}">
                                        <span><strong>{{ chr(65 + $i) }}.</strong> {{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($questions as $question)
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-go="{{ $loop->index }}">{{ $loop->iteration }}</button>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-light" data-step="-1" id="btn-prev">Sebelumnya</button>
                            <button type="button" class="btn btn-dark" data-step="1" id="btn-next">Berikutnya</button>
                            <button type="button" class="btn btn-success d-none" id="btn-finish"
        data-bs-toggle="modal" data-bs-target="#submitModal">Kirim Jawaban</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="submitModal" tabindex="-1" aria-labelledby="submitModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="submitModalTitle">Kirim jawaban sekarang?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Anda menjawab <strong data-answered>0</strong> dari {{ $questions->count() }} soal.
                Jawaban tidak dapat diubah setelah dikirim.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Periksa Lagi</button>
                <button type="button" class="btn btn-success" id="confirm-submit">Ya, Kirim</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const root = document.getElementById('assessment-runner');
        const form = document.getElementById('assessment-form');
        const total = Number(root.dataset.total);

        const panes = [...root.querySelectorAll('[data-pane]')];
        const goButtons = [...root.querySelectorAll('[data-go]')];
        const prev = document.getElementById('btn-prev');
        const next = document.getElementById('btn-next');
        const finish = document.getElementById('btn-finish');
             const timer = document.getElementById('timer');
     // Hitung mundur berbasis jam (bukan dikurangi 1 per detik).
     const deadline = Date.now() + Number(root.dataset.remaining) * 1000;
     let submitting = false;

     function submitNow() {
         if (submitting) return;
         submitting = true;
         form.submit();
     }

     function tick() {
         const remaining = Math.max(0, Math.round((deadline - Date.now()) / 1000));
         const m = String(Math.floor(remaining / 60)).padStart(2, '0');
         const s = String(remaining % 60).padStart(2, '0');

         timer.textContent = m + ':' + s;
         timer.classList.toggle('text-bg-danger', remaining <= 120);
         timer.classList.toggle('text-bg-dark', remaining > 120);

         if (remaining <= 0) {
             clearInterval(interval);
             submitNow();
         }
     }

        let current = 0;

        const isAnswered = (i) => panes[i].querySelector('input[type=radio]:checked') !== null;

        function render() {
            panes.forEach((pane, i) => pane.classList.toggle('d-none', i !== current));

            goButtons.forEach((btn, i) => {
                const answered = isAnswered(i);
                btn.classList.toggle('btn-primary', answered);
                btn.classList.toggle('btn-outline-secondary', !answered);
                btn.classList.toggle('border-dark', i === current);
                btn.classList.toggle('border-2', i === current);
            });

            prev.disabled = current === 0;
            next.classList.toggle('d-none', current === total - 1);
            finish.classList.toggle('d-none', current !== total - 1);

            const count = panes.filter((_, i) => isAnswered(i)).length;
            root.querySelectorAll('[data-answered]').forEach((el) => (el.textContent = count));
        }

        root.addEventListener('click', (event) => {
            const go = event.target.closest('[data-go]');
            const step = event.target.closest('[data-step]');

            if (go) current = Number(go.dataset.go);
            if (step) current = Math.min(total - 1, Math.max(0, current + Number(step.dataset.step)));

            if (go || step) render();
        });

             form.addEventListener('change', render);
     document.getElementById('submitModal').addEventListener('show.bs.modal', render);
     document.getElementById('confirm-submit').addEventListener('click', submitNow);

     const interval = setInterval(tick, 1000);
     render();
     tick();
    })();
</script>
@endpush