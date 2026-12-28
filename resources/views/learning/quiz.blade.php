@extends('layouts.app')

@section('title', 'Kuis '.$module->title.' — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('learning.index') }}">Akademi Belajar</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('learning.modules.show', ['module' => $module->slug]) }}">{{ $module->title }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kuis Modul</li>
                </ol>
            </nav>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h1 class="h4 fw-bold">Kuis Modul: {{ $module->title }}</h1>
                    <p class="small text-secondary mb-0">
                        {{ $questions->count() }} soal. Lulus dengan minimal {{ $passPercent }}% benar
                        untuk meraih bonus +{{ \App\Services\GamificationService::XP_MODULE_QUIZ_BONUS }} XP. Anda boleh mengulang tanpa batas.
                    </p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('learning.modules.quiz.submit', ['module' => $module->slug]) }}">
                        @csrf

                        @foreach ($questions as $qi => $q)
                            <fieldset class="mb-4">
                                <legend class="h6 fw-semibold">{{ $loop->iteration }}. {{ $q['question'] }}</legend>
                                <div class="list-group">
                                    @foreach ($q['options'] as $oi => $option)
                                        <label class="list-group-item list-group-item-action d-flex gap-3">
                                            <input class="form-check-input flex-shrink-0 mt-1" type="radio"
                                                   name="answers[{{ $qi }}]" value="{{ $oi }}" required>
                                            <span><strong>{{ chr(65 + $oi) }}.</strong> {{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach

                        <button type="submit" class="btn btn-success">Kirim Jawaban Kuis</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection