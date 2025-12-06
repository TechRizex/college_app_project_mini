@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-5 bg-gradient-light animate__animated animate__fadeIn">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Login</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-10 py-5">
        <div class="container">
            <div class="login-form card shadow-lg p-4 mx-auto animate__animated animate__zoomIn" style="max-width: 450px; background: linear-gradient(135deg, #ffffff, #f8f9fa);">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__shakeX" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form action="{{ route('user.login.post') }}" method="POST">
                    @csrf
                    <h4 class="modal-title text-center mb-4 fw-bold text-gradient">Login to Your Account</h4>
                    <div class="form-group mb-3">
                        <input type="email" 
                               name="email" 
                               class="form-control form-control-lg rounded-pill shadow-sm @error('email') is-invalid @enderror" 
                               placeholder="Email" 
                               required="required" 
                               value="{{ old('email') }}">
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <input type="password" 
                               name="password" 
                               class="form-control form-control-lg rounded-pill shadow-sm @error('password') is-invalid @enderror" 
                               placeholder="Password" 
                               required="required">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group small text-end mb-4">
                        <a href="{{ route('password.request') }}" class="forgot-link text-gradient hover-effect">Forgot Password?</a>
                    </div> 
                    <input type="submit" class="btn btn-gradient btn-block btn-lg rounded-pill fw-bold" value="Login">              
                </form>
                <div class="text-center small mt-3">
                    Don't have an account? <a href="{{ route('user.register') }}" class="text-gradient hover-effect">Sign up</a>
                </div>
            </div>
        </div>
    </section>
@endsection

<style>
    .bg-gradient-light {
        background: linear-gradient(135deg, #e9ecef 0%, #f8f9fa 100%);
    }
    .text-gradient {
        background: linear-gradient(135deg, #007bff, #00c4ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .form-control {
        transition: all 0.3s ease;
    }
    .form-control:focus {
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
        border-color: #007bff;
    }
    .hover-effect {
        transition: all 0.3s ease;
    }
    .hover-effect:hover {
        color: #00c4ff !important;
        transform: translateX(3px);
    }
</style>