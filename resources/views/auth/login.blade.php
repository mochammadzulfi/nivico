@extends('layouts.app')
@section('title', 'Masuk — NIVICO')
@section('content')
<div class="mx-auto w-[min(420px,calc(100%-32px))] py-12">
    <div class="bg-white border border-[var(--color-line)] rounded-xl p-7 shadow-[0_14px_35px_rgba(10,30,80,.08)]">
        <h1 class="text-xl font-black text-[#0f275e] mb-1">Masuk</h1>
        <p class="text-xs text-[var(--color-muted)] mb-5">Masuk untuk melihat riwayat pesanan Anda.</p>
        <form action="{{ route('login') }}" method="POST" class="space-y-3.5">@csrf
            <div><label class="field-label">Email</label><input name="email" type="email" value="{{ old('email') }}" required class="field-input"></div>
            <div><label class="field-label">Password</label><input name="password" type="password" required class="field-input"></div>
            <label class="flex items-center gap-2 text-xs text-[#52627f]"><input type="checkbox" name="remember"> Ingat saya</label>
            <button class="btn-brand w-full">Masuk</button>
        </form>
        <p class="text-xs text-center mt-4 text-[var(--color-muted)]">Belum punya akun? <a href="{{ route('register') }}" class="text-[var(--color-brand)] font-bold">Daftar</a></p>
    </div>
</div>
@endsection
