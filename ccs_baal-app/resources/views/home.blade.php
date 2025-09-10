@extends('layouts.app')

@section('title', 'CSPC in CSPC')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .home-section {
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
        color: white;
        padding: 80px 20px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }

    .home-section:hover {
        transform: scale(1.02);
    }

    .home-section h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #fff;
    }

    .home-section p {
        font-size: 1.2rem;
        font-weight: 300;
        max-width: 700px;
        margin: 10px auto;
        line-height: 1.7;
    }

    .btn-custom {
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease-in-out;
    }

    .btn-primary-custom {
        background-color: #007bff;
        color: white;
        border: none;
    }

    .btn-primary-custom:hover {
        background-color: #0056b3;
        transform: scale(1.05);
    }

    .btn-success-custom {
        background-color: #28a745;
        color: white;
        border: none;
    }

    .btn-success-custom:hover {
        background-color: #1e7e34;
        transform: scale(1.05);
    }
</style>

<div class="container my-5">
    <div class="home-section text-center">
        <h1>Welcome to CCS in CSPC</h1>
        <p class="lead">This is the official page of the College of Computer Studies at Camarines Sur Polytechnic Colleges. Explore our programs, events, and latest updates.</p>

        <div class="mt-4">
            <a href="/about" class="btn btn-primary-custom btn-custom m-2">ℹ️ About CCS</a>
            <a href="/contact" class="btn btn-success-custom btn-custom m-2">📩 Contact Us</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("✅ CCS in CSPC Home Page Loaded Successfully");
    });
</script>
@endsection
