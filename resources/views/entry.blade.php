{{-- resources/views/entry.blade.php --}}
@extends('layouts.app')

@section('content')
    {{-- ===== Hero Section ===== --}}
    <section id="hero" class="hero-section position-relative d-flex align-items-center" style="min-height: 100vh; overflow: hidden;">
        {{-- Background Image with Gradient Overlay --}}
        <div class="hero-bg position-absolute top-0 start-0 w-100 h-100"></div>

        {{-- Animated Wave Element --}}
        <div class="wave-container position-absolute bottom-0 start-0 w-100">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none" class="wave">
                <path fill="#ffffff" fill-opacity="1" d="M0,288L48,272C96,256,192,224,288,213.3C384,203,480,213,576,218.7C672,224,768,224,864,213.3C960,203,1056,181,1152,181.3C1248,181,1344,203,1392,213.3L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>

        {{-- Overlay Content --}}
        <div class="container position-relative py-5" style="z-index: 1;">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6 text-white hero-text">
                    <h1 class="display-4 fw-bold animate-text">Welcome to PatientCare</h1>
                    <p class="lead mt-3 animate-text delay-1">
                        PatientCare is a patient-first billing portal designed to make hospital billing simpler, clearer, and fairer. built by people, for the people.
                    </p>
                    <div class="d-grid gap-2 d-md-block animate-text delay-2">
                        <a href="#services" class="btn btn-primary btn-lg mt-4 px-4 py-2 rounded-pill">
                            Read More &nbsp;
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block text-center">
                    <div class="hero-illustration">
                        <!-- Simple clean logo -->
                        <img 
                            src="{{ asset('images/pc-b.png') }}" 
                            alt="PatientCare Logo" 
                            class="hero-logo"
                            style="filter: brightness(0) invert(1);"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Feature Cards Section ===== --}}
    <section id="features" class="py-5 bg-primary bg-opacity-10">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 text-center hover-card bg-white">
                        <div class="card-body d-flex flex-column">
                            <div class="icon-wrapper mb-4 mx-auto">
                                <i class="fas fa-file-invoice-dollar fa-3x text-primary"></i>
                            </div>
                            <h4 class="card-title fw-bold">Convergent Billing Design</h4>
                            <p class="card-text text-muted flex-grow-1">PatientCare's billing system combines all medical expenses into a single statement.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 text-center hover-card bg-white">
                        <div class="card-body d-flex flex-column">
                            <div class="icon-wrapper mb-4 mx-auto">
                                <i class="fas fa-user-md fa-3x text-primary"></i>
                            </div>
                            <h4 class="card-title fw-bold">Patient Portal</h4>
                            <p class="card-text text-muted flex-grow-1">Access your medical bills and submit dispute requests through a patient portal designed with your needs in mind.</p>
                        </div>
                    </div>
                </div>
<div class="col-md-4">
    <div class="card h-100 shadow-sm border-0 text-center hover-card bg-white">
        <div class="card-body d-flex flex-column">
            <div class="icon-wrapper mb-4 mx-auto">
                <i class="fab fa-laravel fa-3x text-danger"></i>
            </div>
            <h4 class="card-title fw-bold">Powered by Laravel</h4>
            <p class="card-text text-muted flex-grow-1">PatientCare is built on Laravel, a modern PHP framework designed for web artisans, ensuring reliability and scalability.</p>
        </div>
    </div>
</div>
            </div>
        </div>
    </section>

    {{-- ===== FAQ Section ===== --}}
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold mb-4 text-center">Frequently Asked Questions</h2>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    <strong>What is PatientCare?</strong>
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p class="mb-0">PatientCare is a Hospital Billing System with a Patient Portal and Dispute Management feature.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 2 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    <strong>What can I do with PatientCare?</strong>
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p class="mb-0">With PatientCare, you can view billing information and send dispute requests.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 3 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    <strong>Does it support payment gateways?</strong>
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p class="mb-0">As of now, PatientCare does not support payment gateways.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 4 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    <strong>How can I process disputes?</strong>
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p class="mb-0">To process disputes in PatientCare, navigate to the billing section in your patient portal and follow the prompts to submit a dispute request.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 5 -->
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    <strong>Does it support OPD Transactions?</strong>
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p class="mb-0">As of now, no. it is not specifically designed for OPD Transactions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Footer Section ===== --}}
    <footer class="footer py-4 bg-dark-blue text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-md-6">
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center justify-content-center text-decoration-none">
                        <img src="{{ asset('images/pc-b.png') }}" alt="PatientCare Logo" style="height: 30px; filter: brightness(0) invert(1);" class="me-2">
                        <span class="fw-bold text-white">PatientCare</span>
                    </a>
                    <p class="small mt-3 mb-0">© {{ date('Y') }} PatientCare. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    {{-- Add custom styles --}}
    <style>
        .icon-wrapper {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }
        
        .hover-card:hover .icon-wrapper {
            background-color: rgba(13, 110, 253, 0.2);
        }
        
        .bg-primary.bg-opacity-10 {
            background-color: #e6f0ff !important;
        }
        
        /* FAQ Accordion Styles */
        .accordion-item {
            border-radius: 8px;
            overflow: hidden;
            background-color: white;
        }
        
        .accordion-button {
            padding: 1.25rem 1.5rem;
            font-size: 1.1rem;
            background-color: white;
            box-shadow: none !important;
        }
        
        .accordion-button:not(.collapsed) {
            color: var(--bs-primary);
            background-color: rgba(13, 110, 253, 0.05);
        }
        
        .accordion-button:focus {
            border-color: transparent;
        }
        
        .accordion-button::after {
            background-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .accordion-body {
            padding: 1rem 1.5rem 1.5rem;
            line-height: 1.6;
        }
        
        /* Footer Styles */
        .bg-dark-blue {
            background-color: #0c3b6b;
        }
        
        footer a {
            transition: opacity 0.3s ease;
        }
        
        footer a:hover {
            opacity: 0.8;
        }
        
        /* Hero section styles - simplified */
        .hero-bg {
            background: linear-gradient(135deg, rgba(0, 48, 130, 0.8), rgba(0, 105, 217, 0.7)), 
                        url('{{ asset('images/hero-bg.png') }}') center center no-repeat;
            background-size: cover;
            z-index: 0;
        }

        .hero-text {
            padding: 2rem 0;
        }
        
        .wave-container {
            height: 150px;
            overflow: hidden;
            z-index: 1;
        }
        
        .wave {
            width: 100%;
            height: 100%;
            transform: translateY(50%);
        }
        
        .hero-illustration {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }
        
        .hero-logo {
            width: 300px;
            height: auto;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.3));
        }
        
        /* Mobile optimizations */
        @media (max-width: 992px) {
            .hero-illustration {
                display: none;
            }
            
            .hero-text {
                text-align: center;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                text-align: center;
                padding-top: 90px;
            }
            
            .hero-text {
                padding: 1rem 1rem 3rem;
            }
            
            .wave-container {
                height: 100px;
            }
            
            .display-4 {
                font-size: calc(1.475rem + 2.1vw);
            }
            
            .lead {
                font-size: 1.1rem;
            }
            
            .btn-lg {
                padding: 0.5rem 1.5rem;
                font-size: 1rem;
            }
        }
    </style>
@endsection
