{{--
    View: auth/register
    Fungsi: Form pendaftaran akun public/guest.
--}}
@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0">Daftar Akun Baru</h5>
                    <p class="mb-0 small mt-1">Buat akun public untuk mengakses halaman depan</p>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            @foreach($errors->all() as $error)
                                <div><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('public.register.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="Nama Anda"
                                   required autofocus>
                            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" 
                                   placeholder="email@example.com"
                                   required>
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Gunakan email yang aktif
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Minimal 8 karakter"
                                   required>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <small class="text-muted d-block mt-1">
                                <i class="fas fa-lock"></i> Password harus minimal 8 karakter
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                   class="form-control @error('password_confirmation') is-invalid @enderror" 
                                   placeholder="Ulangi password"
                                   required>
                            @error('password_confirmation')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <button type="submit" class="btn btn-success flex-grow-1">
                                <i class="fas fa-user-plus"></i> Daftar
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>

                        <hr>

                        <p class="text-center text-muted small mb-0">
                            Sudah punya akun? 
                            <a href="{{ route('public.login') }}" class="text-decoration-none fw-bold">
                                Login di sini
                            </a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
