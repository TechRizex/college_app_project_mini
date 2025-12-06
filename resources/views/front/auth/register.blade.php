@extends('front.layouts.app')

@section('content')
    <section class="section-5 pt-3 pb-3 mb-5 bg-gradient-light animate__animated animate__fadeIn">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Register</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-10 py-5">
        <div class="container">
            <div class="login-form card shadow-lg p-4 mx-auto animate__animated animate__zoomIn" style="max-width: 450px; background: linear-gradient(135deg, #ffffff, #f8f9fa);">
                <form action="{{ route('user.register.post') }}" method="POST">
                    @csrf
                    <h4 class="modal-title text-center mb-4 fw-bold text-gradient">Create New Account</h4>
                    <div class="form-group mb-3">
                        <input type="text" 
                               name="name" 
                               class="form-control form-control-lg rounded-pill shadow-sm @error('name') is-invalid @enderror" 
                               placeholder="Name" 
                               required="required" 
                               value="{{ old('name') }}">
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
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
                    <div class="form-group mb-4">
                        <input type="password" 
                               name="password_confirmation" 
                               class="form-control form-control-lg rounded-pill shadow-sm" 
                               placeholder="Confirm Password" 
                               required="required">
                    </div>
                    <input type="submit" class="btn btn-gradient btn-block btn-lg rounded-pill fw-bold" value="Register">              
                </form>
                <div class="text-center small mt-3">
                    Already have an account? <a href="{{ route('user.login') }}" class="text-gradient hover-effect">Login</a>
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