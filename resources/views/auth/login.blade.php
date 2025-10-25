{{-- Menggunakan layout 'guest.blade.php' yang baru kita buat --}}
@extends('layouts.guest')

@section('title', 'Login')

@section('content')

<div class="login-card">
    <div class="text-center">
        <p class="text-muted">Silakan login untuk melanjutkan</p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger mt-3" role="alert">
            {{ $errors->first() }}
        </div>
    @endif
    <form method="POST" action="{{-- route('login.post') --}}" class="mt-4">
        {{-- Kita akan tambahkan action route-nya nanti --}}
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="anda@email.com" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">
                    Ingat Saya
                </label>
            </div>
            <a href="#" class="form-text text-decoration-none">Lupa Password?</a>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary-gradient">Login</button>
        </div>

    </form>

</div>

@endsection