@extends('layouts.app')
@section('title', 'Daftar — NIVICO')
@section('content')
<div class="mx-auto w-[min(440px,calc(100%-32px))] py-12">
    <div class="bg-white border border-[var(--color-line)] rounded-xl p-7 shadow-[0_14px_35px_rgba(10,30,80,.08)]">
        <h1 class="text-xl font-black text-[#0f275e] mb-1">Daftar Akun</h1>
        <p class="text-xs text-[var(--color-muted)] mb-5">Buat akun untuk belanja lebih cepat.</p>
        <form action="{{ route('register') }}" method="POST" class="space-y-3.5">@csrf
            <div><label class="field-label">Nama Lengkap</label><input name="name" value="{{ old('name') }}" required class="field-input"></div>
            <div><label class="field-label">Email</label><input name="email" type="email" value="{{ old('email') }}" required class="field-input"></div>
            <div><label class="field-label">No. WhatsApp</label><input name="phone" value="{{ old('phone') }}" class="field-input"></div>
            <div><label class="field-label">Password</label><input name="password" type="password" required class="field-input"></div>
            <div><label class="field-label">Konfirmasi Password</label><input name="password_confirmation" type="password" required class="field-input"></div>
            <button class="btn-brand w-full">Daftar</button>
        </form>
        <p class="text-xs text-center mt-4 text-[var(--color-muted)]">Sudah punya akun? <a href="{{ route('login') }}" class="text-[var(--color-brand)] font-bold">Masuk</a></p>
    </div>
</div>
@endsection
