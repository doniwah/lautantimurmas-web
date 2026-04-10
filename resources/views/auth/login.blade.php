@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary/5 via-background to-primary/10">
    <div class="w-full max-w-md p-8">
        {{-- Logo & Title --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary/10 mb-4">
                <i data-lucide="package" class="w-8 h-8 text-primary"></i>
            </div>
            <h1 class="text-3xl font-bold text-foreground mb-2">Stock & Bundle</h1>
            <p class="text-muted-foreground">Sistem Manajemen Inventori</p>
        </div>

        {{-- Login Card --}}
        <div class="rounded-2xl border border-border bg-card shadow-lg p-8">
            <h2 class="text-2xl font-semibold text-foreground mb-6">Masuk</h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div class="space-y-2">
                    <label for="email" class="form-label">Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-3 top-3 h-4 w-4 text-muted-foreground"></i>
                        <input id="email" type="email" name="email" placeholder="nama@email.com" class="form-input pl-10" value="{{ old('email') }}" required autofocus style="width:100%;padding:0.625rem 0.75rem 0.625rem 2.5rem;background:#ffffff;border:1px solid hsl(220 13% 91%);border-radius:0.5rem;color:hsl(224 71% 4%);font-size:0.875rem;outline:none;">
                    </div>
                </div>

                {{-- Password --}}
                <div class="space-y-2">
                    <label for="password" class="form-label">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="absolute left-3 top-3 h-4 w-4 text-muted-foreground"></i>
                        <input id="password" type="password" name="password" placeholder="••••••••" class="form-input pl-10" required style="width:100%;padding:0.625rem 0.75rem 0.625rem 2.5rem;background:#ffffff;border:1px solid hsl(220 13% 91%);border-radius:0.5rem;color:hsl(224 71% 4%);font-size:0.875rem;outline:none;">
                    </div>
                </div>

                {{-- Error --}}
                @if($errors->any())
                <div class="rounded-lg bg-destructive/10 border border-destructive/20 p-3">
                    <p class="text-sm text-destructive">{{ $errors->first() }}</p>
                </div>
                @endif

                {{-- Submit --}}
                <button type="submit" class="w-full gradient-primary text-white py-2.5 rounded-lg font-medium hover:opacity-90 transition-opacity shadow-glow">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-muted-foreground mt-6">
            © 2026 Stock & Bundle. All rights reserved.
        </p>
    </div>
</div>

<style>
    .form-label { display:block; font-size:0.875rem; font-weight:500; color:hsl(224 71% 4%); margin-bottom:0.375rem; }
    input:focus { border-color: hsl(252 87% 68%) !important; box-shadow: 0 0 0 2px hsl(252 87% 68% / 0.2); }
</style>
@endsection
