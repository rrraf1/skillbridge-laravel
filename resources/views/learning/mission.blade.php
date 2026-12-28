@extends('layouts.app')

@section('title', $mission->title.' — SkillBridge SMK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('learning.index') }}">Akademi Belajar</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('learning.modules.show', ['module' => $module->slug]) }}">{{ $module->title }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $mission->title }}</li>
                </ol>
            </nav>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <h1 class="h3 fw-bold mb-0">{{ $mission->title }}</h1>
                        <span class="badge {{ $completed ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $completed ? 'Selesai' : '+'.$mission->points_xp.' XP' }}
                        </span>
                    </div>

                    {!! $contentHtml !!}
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Kuis Singkat</h2>

                    @if ($completed)
                        <div class="alert alert-success mb-0">Misi ini sudah selesai dan XP sudah diklaim.</div>
                    @else
                        <form id="mission-form" method="POST" action="{{ route('learning.missions.complete', $mission) }}">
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

                            <button type="submit" class="btn btn-primary">Selesaikan Misi</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection