@extends('layout.master')

@section('main')
    <div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm p-4 w-100" style="max-width: 500px; border-radius: 1rem;">
            <h3 class="card-title text-center mb-4">Contactez-nous</h3>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('contact.sendMail') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" placeholder="Nom" value="{{ old('nom') }}">
                    @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}">
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" placeholder="Votre message" rows="5">{{ old('message') }}</textarea>
                    @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">Envoyer</button>
            </form>
        </div>
    </div>
@endsection
