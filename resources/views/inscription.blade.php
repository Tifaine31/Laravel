@extends('layout.master')

@section('main')
    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm p-4 w-100" style="max-width: 400px; border-radius: 1rem;">

            <h3 class="card-title text-center mb-4">Inscription</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('inscription.submit') }}" method="POST" novalidate>
                @csrf

                <!-- Email -->
                <div class="mb-3 position-relative">
                    <i class="bi bi-envelope form-icon" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#6c757d;"></i>
                    <input type="email" name="email" id="email"
                           class="form-control ps-4 @error('email') is-invalid @enderror"
                           placeholder="Email" value="{{ old('email') }}">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Mot de passe -->
                <div class="mb-3 position-relative">
                    <i class="bi bi-lock form-icon" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#6c757d;"></i>
                    <input type="password" name="password" id="mdp"
                           class="form-control ps-4 @error('password') is-invalid @enderror"
                           placeholder="Mot de passe">
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirmation mot de passe -->
                <div class="mb-4 position-relative">
                    <i class="bi bi-lock-fill form-icon" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#6c757d;"></i>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control ps-4 @error('password_confirmation') is-invalid @enderror"
                           placeholder="Confirmer le mot de passe">
                    @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
