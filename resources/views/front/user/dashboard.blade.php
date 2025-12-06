@extends('front.layouts.app')

@section('content')
 
    <section class="section-5 pt-3 pb-3 mb-3 bg-white" >
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item">Dashboard</li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section-10" style="margin-top: 50px;">
        <div class="container">
            <h4>Welcome, {{ $user['name'] }}!</h4>
            <p>Email: {{ $user['email'] }}</p>
            
            <p>You are logged in as a regular user.</p>
        </div>
    </section>
 
@endsection