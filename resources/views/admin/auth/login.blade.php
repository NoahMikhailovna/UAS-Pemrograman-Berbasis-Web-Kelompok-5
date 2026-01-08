{{--
    View: admin/auth/login
    Fungsi: Form login untuk area admin dan staff.
--}}
@extends('admin.layouts.app')

@section('title', __('admin.login_title'))
@section('page_title', __('admin.login_title'))

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height:60vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header text-center bg-white">
                <h5 class="mb-0">{{ __('admin.login_title') }}</h5>
                <p class="mb-0 text-muted small">{{ __('admin.login_subtitle') }}</p>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('admin.login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('admin.email') }}</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('admin.password') }}</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">{{ __('admin.login') }}</button>
                        <a href="/" class="btn btn-outline-secondary">{{ __('admin.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
