@extends('layout.master')

@section('content')
<!-- breadcrumb-area start -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <h2 class="breadcrumb-title">Login</h2>
                <!-- breadcrumb-list start -->
                <ul class="breadcrumb-list">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Login</li>
                </ul>
                <!-- breadcrumb-list end -->
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area end -->
<!-- Login Area Start -->
<div class="login-area pt-100px pb-100px">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="login-wrapper">
                    <div class="login-title mb-30">
                        <h2 class="title">Login to Your Account</h2>
                        <p class="subtitle">Enter your credentials to access your account</p>
                    </div>
                    <form class="login-form" method="POST" action="{{ url('/login') }}">
                        @csrf
                        <div class="row">
                            @if ($errors->any())
                                <div class="col-12 mb-30px">
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            <div class="col-12 mb-30px">
                                <label for="email">Username <span class="required">*</span></label>
                                <input type="text" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your username" required autocomplete="username" class="@error('email') is-invalid @enderror" />
                                @error('email')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 mb-30px">
                                <label for="password">Password <span class="required">*</span></label>
                                <input type="password" id="password" name="password" placeholder="Enter your password" required autocomplete="current-password" />
                            </div>
                            <div class="col-12 mb-30px">
                                <div class="login-extra d-flex justify-content-between align-items-center">
                                    <div class="remember-me">
                                        <input type="checkbox" id="remember" name="remember" />
                                        <label for="remember">Remember me</label>
                                    </div>
                                    <div class="forgot-password">
                                        <a href="#">Forgot your password?</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-20px">
                                <button class="btn btn-primary btn-hover-primary w-100" type="submit">Login</button>
                            </div>
                            <div class="col-12">
                                <div class="login-register text-center">
                                    <p>Don't have an account? <a href="{{ url('/register') }}">Register here</a></p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Login Area End -->
@endsection

