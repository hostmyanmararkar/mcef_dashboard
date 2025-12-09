@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <div class="container">
        <div class="row justify-content-center align-content-center" style="height: 90vh;">
            <div class="col-lg-4 col-md-6 text-center">
                <div class="card card-theme text-start">
                    <div class="card-body">
                        <div class="text-center p-4">
                            <img src="{{ asset('assets/img/avatars/logo.png') }}" alt="Logo" width="200px" />
                        </div>
                        <h4 class="text-center">Login</h4>
                        <p class="text-muted text-center">Please fill the login form</p>

                        @if (session()->has('message'))
                            <p class="alert alert-info">
                                {{ session()->get('message') }}
                            </p>
                        @endif
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group mt-2">
                                <label for="" class="form-label required">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" required autofocus>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mt-3">
                                <label for="" class="form-label required">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>

                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>

                            <div class="text-center mb-3">
                                <button type="submit" class="btn btn-theme mt-4 w-100 rounded-pill"><i
                                        class="fa-solid fa-lock-open"></i> Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
