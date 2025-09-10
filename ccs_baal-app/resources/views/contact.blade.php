@extends('layouts.app')

@section('title', 'Contact CCS - CSPC')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .contact-section {
        background: linear-gradient(135deg, #0056b3, #007bff);
        color: white;
        padding: 80px 20px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }

    .contact-section:hover {
        transform: scale(1.02);
    }

    .contact-section h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #fff;
    }

    .contact-form {
        background: #ffffff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        max-width: 500px;
        margin: 20px auto;
    }

    .form-label {
        font-weight: 600;
        color: #333;
    }

    .form-control {
        border-radius: 8px;
        padding: 12px;
        font-size: 1rem;
        transition: all 0.3s ease-in-out;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.6);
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
    <div class="contact-section text-center">
        <h1>Contact CCS - CSPC</h1>
        <p class="lead">We’d love to hear from you! Send us your inquiries, suggestions, or feedback about the College of Computer Studies at CSPC.</p>
        
        <form action="#" method="POST" class="contact-form shadow">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Message:</label>
                <textarea name="message" rows="4" class="form-control" placeholder="Write your message here..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary-custom btn-custom w-100">📨 Send Message</button>
        </form>

        <div class="mt-4">
            <a href="/home" class="btn btn-primary-custom btn-custom m-2">🏠 Back to Home</a>
            <a href="/about" class="btn btn-success-custom btn-custom m-2">ℹ️ About CCS</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("✅ CCS Contact Page Loaded Successfully");

        const form = document.querySelector("form");
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            alert("✅ Your message has been sent successfully!");
        });
    });
</script>
@endsection
