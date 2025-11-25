{{-- 


@extends('layouts.guest')

@section('title', 'Welcome')

@section('content')
    <div class="text-center py-5">
        <h1 class="display-4">Welcome to the School Online Voting System</h1>
        <p class="lead">Secure, Fast, and Transparent Digital Elections</p>

     
     </div>
@endsection 



 --}}


 @extends('layouts.guest')

@section('title', 'Welcome - School Online Voting System')

@section('content')
<style>
    .hero {
    
        
        color: white;
        padding: 80px 20px;
        text-align: center;
    }
    .features {
        padding: 60px 20px;
        background-color: #f8f9fc;
    }
    .feature-box {
        padding: 30px;
        border-radius: 10px;
        background-color: white;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }
    .feature-box:hover {
        transform: translateY(-5px);
    }
</style>

<div class="hero bg-dark">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to the School Online Voting System</h1>
        <p class="lead mt-3">Secure · Fast · Transparent · Easy to Use</p>
        {{-- <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-light btn-lg me-3">Login</a>
            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Register</a>
        </div> --}}
    </div>
</div>

<div class="features">
    <div class="container text-center">
        <h2 class="mb-5 fw-bold text-dark">Why Choose Our Voting System?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <h5 class="fw-semibold">🔐 Secure</h5>
                    <p>Votes are encrypted and only accessible to authorized admins.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <h5 class="fw-semibold">⚡ Fast</h5>
                    <p>Results are processed instantly with real-time dashboard updates.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <h5 class="fw-semibold">📱 User-Friendly</h5>
                    <p>Simple interface for both students and administrators to use easily.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

