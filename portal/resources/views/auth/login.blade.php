@extends('layouts.auth')

@section('title', 'Masuk Portal Internal')

@section('content')
    <div class="space-y-6">
        <div class="space-y-2.5 sth-animate-hero">
            <div class="w-10 h-0.5 bg-accent sth-animate-rule" aria-hidden="true"></div>
            <h1 class="font-headline text-headline-md text-primary">Masuk Portal Internal</h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Masuk menggunakan akun Admin atau Editor STH.
            </p>
        </div>

        @if (session('success'))
            <x-alert variant="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-alert variant="error" :message="session('error')" />
        @endif

        <div class="bg-surface border border-outline-variant rounded-md p-6 sm:p-7 sth-animate-hero-delay-1">
            <form
                method="POST"
                action="{{ route('login.store') }}"
                x-data="{ showPassword: false, submitting: false }"
                @submit="submitting = true"
                class="space-y-5"
                novalidate
            >
                @csrf

                <x-input
                    label="Email Institusi"
                    name="email"
                    type="email"
                    placeholder="nama@sth.ac.id"
                    autocomplete="username"
                    required
                    autofocus
                />

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="font-label text-label-md text-on-surface-strong">
                        Kata Sandi <span class="text-error" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            type="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                            class="w-full px-3 pr-10 py-2 rounded-sm border bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant/70 transition-colors duration-150 ease-out focus:outline-none focus:ring-2 focus:ring-royal-blue/30 focus:border-royal-blue {{ $errors->has('password') ? 'border-error focus:border-error focus:ring-error/25' : 'border-outline' }}"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-on-surface-variant hover:text-primary transition-colors duration-150"
                        >
                            <span class="material-symbols-outlined text-[18px]" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <label for="remember" class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="w-4 h-4 rounded-sm border-outline text-primary focus:ring-royal-blue"
                    >
                    <span class="font-body text-body-sm text-on-surface">Pertahankan sesi masuk</span>
                </label>

                <x-button type="submit" variant="primary" size="lg" class="w-full" x-bind:disabled="submitting">
                    <span x-show="!submitting">Masuk</span>
                    <span x-show="submitting" x-cloak>Memverifikasi...</span>
                </x-button>
            </form>
        </div>

        <p class="font-body text-body-sm text-on-surface-variant sth-animate-hero-delay-2">
            Pendaftaran akun publik tidak tersedia. Hubungi Administrator STH jika memerlukan akses.
        </p>
    </div>
@endsection
