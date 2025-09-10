@extends('layouts.app')

@section('title', 'About CCS - CSPC')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .about-section {
        background: linear-gradient(135deg, #0056b3, #007bff);
        color: white;
        padding: 80px 20px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }

    .about-section:hover {
        transform: scale(1.02);
    }

    .about-section h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #fff;
    }

    .about-section p {
        font-size: 1.2rem;
        font-weight: 300;
        max-width: 750px;
        margin: 0 auto;
        line-height: 1.8;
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
        background-color: #ffc107;
        color: black;
        border: none;
    }

    .btn-success-custom:hover {
        background-color: #e0a800;
        transform: scale(1.05);
    }
</style>

<div class="container my-5">
    <div class="about-section text-center">
        <h1>About CCS - CSPC</h1>
        <p class="lead mt-3">
            The <b>College of Computer Studies (CCS)</b> at <b>Camarines Sur Polytechnic Colleges</b> is dedicated to producing 
            globally competitive IT professionals, software engineers, and innovators.  
            We focus on providing quality education, research opportunities, and industry-based training to prepare students for 
            the ever-evolving world of technology.
        </p>

        <p class="mt-3">
            Our programs are designed to equip students with the latest skills in programming, networking, data analytics, and 
            emerging technologies, ensuring they are ready to face real-world challenges and contribute to the growing IT industry.
        </p>

        <div class="mt-4">
            <a href="/home" class="btn btn-primary-custom btn-custom m-2">🏠 Back to Home</a>
            <a href="/contact" class="btn btn-success-custom btn-custom m-2">📩 Contact Us</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("✅ About CCS Page Loaded Successfully");
    });
</script>
@endsection
