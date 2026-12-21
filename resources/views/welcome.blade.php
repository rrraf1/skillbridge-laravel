@extends('layouts.app')

@section('title', 'SkillBridge SMK')

@section('content')
<div class="container py-5">
    <h1 class="h2 fw-bold">SkillBridge SMK</h1>
    <p class="text-secondary">Platform persiapan karier siswa SMK.</p>
    <a href="{{ route('landing') }}" class="btn btn-dark">Kunjungi halaman utama</a>
</div>
@endsection
