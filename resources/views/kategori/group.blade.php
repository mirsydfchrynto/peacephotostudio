@extends('layouts.app')

@section('title', 'Group Session - Peace Picture Studio')

@push('styles')
<style>
    /* Import Dancing Script Font */
    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap');
    
    /* Base Styles - Ultra Optimized */
    html, body {
        height: 100%;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden;
        overflow-y: auto;
    }

    .font-dancing {
        font-family: 'Dancing Script', cursive;
    }

    /* Ultra Compact Container - ALWAYS scrollable */
    .main-container {
        min-height: 100vh;
        position: relative;
        padding-bottom: 5rem;
        overflow: visible;
    }

    /* Cinematic Background - Warm Family Theme */
    .cinematic-bg {
        background-position: center;
        background-size: cover;
        position: fixed;
        inset: 0;
        z-index: 0;
    }

    .cinematic-overlay {
        background: linear-gradient(135deg,
            rgba(251, 146, 60, 0.7) 0%,
            rgba(245, 158, 11, 0.5) 25%,
            rgba(217, 119, 6, 0.3) 50%,
            rgba(245, 158, 11, 0.5) 75%,
            rgba(251, 146, 60, 0.7) 100%);
        position: absolute;
        inset: 0;
        z-index: 1;
    }

    .cinematic-vignette {
        background: radial-gradient(ellipse at center,
            rgba(251, 146, 60, 0.1) 0%,
            rgba(245, 158, 11, 0.3) 50%,
            rgba(217, 119, 6, 0.6) 100%);
        position: absolute;
        inset: 0;
        z-index: 2;
    }

    /* LARGER Side Galleries */
    .side-panel {
        position: fixed;
        top: 0;
        bottom: 0;
        width: 8rem;
        background: rgba(251, 146, 60, 0.15);
        backdrop-filter: blur(12px);
        z-index: 3;
        display: none;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    @media (min-width: 1280px) {
        .side-panel {
            display: block;
        }
        .main-content {
            margin-left: 8rem;
            margin-right: 8rem;
        }
    }

    /* Gallery System */
    .gallery-container {
        height: 100%;
        overflow: hidden;
        position: relative;
    }

    .gallery-scroll {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding: 1.5rem 1rem;
        will-change: transform;
        position: absolute;
        width: 100%;
        animation-fill-mode: none;
        animation-iteration-count: infinite;
    }

    .gallery-scroll.up {
        animation: scrollUpSeamless var(--scroll-duration, 60s) linear infinite;
    }

    .gallery-scroll.down {
        animation: scrollDownSeamless var(--scroll-duration, 70s) linear infinite;
    }

    .gallery-item {
        flex-shrink: 0;
        padding: 0.375rem;
    }

    .gallery-item img {
        width: 100%;
        height: 5.5rem;
        object-fit: cover;
        border-radius: 0.75rem;
        opacity: 0.4;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .gallery-item:hover img {
        opacity: 0.8;
        transform: scale(1.05);
        border-color: rgba(255, 255, 255, 0.25);
    }

    /* Perfect Content Layout */
    .content-wrapper {
        position: relative;
        z-index: 20;
        padding-top: 2rem;
        padding-bottom: 6rem;
        min-height: 100vh;
        overflow: visible;
    }

    /* Hero Section */
    .hero-section {
        margin-bottom: 3rem;
        text-align: center;
    }

    .studio-brand {
        font-size: clamp(0.75rem, 1.2vw, 1rem);
        font-weight: 300;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 1rem;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.6));
    }

    .hero-title {
        font-size: clamp(2.5rem, 8vw, 5rem);
        line-height: 1.05;
        background: linear-gradient(135deg,
            #ffffff 0%,
            #fef3c7 40%,
            #fbbf24 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 400;
        margin-bottom: 1rem;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.7));
    }

    .hero-description {
        font-size: clamp(0.9375rem, 1.4vw, 1.125rem);
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 300;
        max-width: 36rem;
        margin: 0 auto;
        filter: drop-shadow(0 1px 3px rgba(0, 0, 0, 0.5));
    }

    /* Pricing Image Section */
    .pricing-image-section {
        margin-bottom: 3rem;
        text-align: center;
    }

    .pricing-image {
        max-width: 100%;
        height: auto;
        border-radius: 1.5rem;
        box-shadow: 0 20px 60px rgba(251, 146, 60, 0.3);
        border: 2px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        margin: 0 auto;
        display: block;
    }

    /* Package Cards - Horizontal Scroll */
    .packages-section {
        margin-bottom: 3rem;
    }

    .packages-container {
        overflow: hidden;
    }

    .packages-scroll {
        display: flex;
        gap: 1rem;
        padding: 0 1rem;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .packages-scroll::-webkit-scrollbar {
        display: none;
    }

    @media (min-width: 768px) {
        .packages-scroll {
            justify-content: center;
            overflow-x: visible;
        }
    }

    .package-card {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 1.5rem;
        padding: 2rem;
        backdrop-filter: blur(15px);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(251, 146, 60, 0.2);
        min-width: 220px;
        flex-shrink: 0;
        scroll-snap-align: center;
    }

    .package-card:hover {
        transform: translateY(-8px) scale(1.02);
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 60px rgba(251, 146, 60, 0.3);
    }

    .package-card.selected {
        transform: translateY(-8px) scale(1.02);
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: 0 20px 60px rgba(251, 146, 60, 0.4);
    }

    .package-card.selected::after {
        content: '✓';
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 2rem;
        height: 2rem;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.875rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
    }

    .package-title {
        font-size: 1.375rem;
        font-weight: 600;
        color: white;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .package-price {
        font-size: 1.125rem;
        font-weight: 700;
        color: #fef3c7;
        text-align: center;
        margin-bottom: 1rem;
    }

    .package-features {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .package-features li {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .package-features li::before {
        content: '★';
        color: #fbbf24;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    /* Form Section */
    .form-section {
        max-width: 32rem;
        margin: 0 auto 2rem;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 2rem;
        padding: 2rem;
        backdrop-filter: blur(15px);
        box-shadow: 0 12px 40px rgba(251, 146, 60, 0.2);
    }

    .form-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: white;
        margin-bottom: 2rem;
        text-align: center;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-size: 0.9375rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.75rem;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.1);
        font-size: 0.9375rem;
        color: white;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.6);
        box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.2);
        background: rgba(255, 255, 255, 0.15);
    }

    .form-input::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    /* Submit Button */
    .submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 1.25rem 3rem;
        font-size: 1.125rem;
        font-weight: 600;
        color: white;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        border-radius: 2rem;
        cursor: pointer;
        transition: all 0.4s ease;
        box-shadow: 0 8px 32px rgba(245, 158, 11, 0.4);
        position: relative;
        overflow: hidden;
        min-width: 12rem;
        width: 100%;
        max-width: 20rem;
        margin: 0 auto;
    }

    .submit-btn:hover {
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 16px 48px rgba(245, 158, 11, 0.5);
    }

    .submit-btn svg {
        width: 1.25rem;
        height: 1.25rem;
        transition: transform 0.3s ease;
    }

    .submit-btn:hover svg {
        transform: translateX(4px);
    }

    /* Animations */
    @keyframes scrollUpSeamless {
        0% { transform: translateY(0); }
        100% { transform: translateY(-50%); }
    }

    @keyframes scrollDownSeamless {
        0% { transform: translateY(-50%); }
        100% { transform: translateY(0); }
    }

    .animate-fade-in {
        animation: fadeInUp 0.8s ease-out forwards;
        opacity: 0;
        transform: translateY(20px);
    }

    .animate-fade-in:nth-child(1) { animation-delay: 0.1s; }
    .animate-fade-in:nth-child(2) { animation-delay: 0.2s; }
    .animate-fade-in:nth-child(3) { animation-delay: 0.3s; }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Success Message */
    .success-message {
        background: rgba(34, 197, 94, 0.2);
        border: 1px solid rgba(34, 197, 94, 0.4);
        border-radius: 1rem;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        color: #86efac;
        font-size: 0.9375rem;
        text-align: center;
        display: none;
        backdrop-filter: blur(10px);
    }

    .success-message.show {
        display: block;
        animation: fadeInUp 0.5s ease-out;
    }

    /* Responsive Optimizations */
    @media (max-width: 640px) {
        .content-wrapper {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        
        .package-card {
            padding: 1.5rem;
            min-width: 200px;
        }
        
        .form-section {
            padding: 1.5rem;
        }
        
        .submit-btn {
            padding: 1rem 2rem;
            font-size: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="main-container w-full">
    <!-- Cinematic Background -->
    <div class="cinematic-bg" style="background-image: url('{{ asset('images/family.jpg') }}');">
        <div class="cinematic-overlay"></div>
        <div class="cinematic-vignette"></div>
    </div>

    <!-- Side Galleries -->
    <div class="side-panel" style="left: 0;">
        <div class="gallery-container">
            <div class="gallery-scroll up" id="leftGallery"></div>
        </div>
    </div>

    <div class="side-panel" style="right: 0;">
        <div class="gallery-container">
            <div class="gallery-scroll down" id="rightGallery"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content-wrapper px-3 sm:px-4 lg:px-6 main-content">
        <div class="w-full max-w-6xl mx-auto">
            
            <!-- Hero Section -->
            <div class="hero-section animate-fade-in">
                <div class="studio-brand">Peace Picture Studio</div>
                <h1 class="hero-title font-dancing">Group Session</h1>
                <p class="hero-description">
                    Personal / Group / Maternity / Graduation / Family - Perfect portraits with natural moments and beautiful compositions
                </p>
            </div>

            <!-- Pricing Image Section -->
            <div class="pricing-image-section animate-fade-in">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/Group.jpg-N7dsD6juHGVetXNTXpBVlG1RIy9avz.jpeg" alt="Group Session Pricing" class="pricing-image">
            </div>

            <!-- Package Selection - Horizontal Scroll -->
            <div class="packages-section animate-fade-in">
                <div class="packages-container">
                    <div class="packages-scroll">
                        <!-- Plain Package -->
                        <div class="package-card" data-package="plain">
                            <h3 class="package-title font-dancing">PLAIN</h3>
                            <div class="package-price">IDR 300k</div>
                            <ul class="package-features">
                                <li>20 Mnt Photoshoot</li>
                                <li>Max 4 Persons</li>
                                <li>1 Background</li>
                                <li>10 Edited Photos</li>
                                <li>1 Photo Printed 12RS</li>
                                <li>Max 1 Wardrobes</li>
                                <li>Google Drive 1 Month</li>
                            </ul>
                            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.7); margin-top: 0.5rem; text-align: center;">
                                Note: Tambah Frame 12RS Only 35k
                            </div>
                        </div>

                        <!-- Grande Package -->
                        <div class="package-card" data-package="grande">
                            <h3 class="package-title font-dancing">GRANDE</h3>
                            <div class="package-price">IDR 500k</div>
                            <ul class="package-features">
                                <li>35 Mnt Photoshoot</li>
                                <li>Max 4 Persons</li>
                                <li>2 Background</li>
                                <li>20 Edited Photos</li>
                                <li>1 Photo Printed 16RS</li>
                                <li>Max 2 Wardrobes</li>
                                <li>Google Drive 1 Month</li>
                            </ul>
                            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.7); margin-top: 0.5rem; text-align: center;">
                                Note: Tambah Frame 16RS Only 60k
                            </div>
                        </div>

                        <!-- Royal Package -->
                        <div class="package-card" data-package="royal">
                            <h3 class="package-title font-dancing">ROYAL</h3>
                            <div class="package-price">IDR 700k</div>
                            <ul class="package-features">
                                <li>50 Mnt Photoshoot</li>
                                <li>Max 4 Persons</li>
                                <li>4 Background</li>
                                <li>30 Edited Photos</li>
                                <li>1 Photo Printed 16RS</li>
                                <li>Max 2 Wardrobes</li>
                                <li>Google Drive 1 Month</li>
                            </ul>
                            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.7); margin-top: 0.5rem; text-align: center;">
                                Note: Tambah Frame 16RS Only 60k
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="form-section animate-fade-in">
                <h2 class="form-title font-dancing">Book Your Session</h2>
                
                <div class="success-message" id="successMessage">
                    <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Booking request sent successfully! We'll contact you soon via WhatsApp.
                </div>

                <form id="bookingForm">
                    <!-- Name Input -->
                    <div class="form-group">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-input" 
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone" class="form-label">Nomor WhatsApp</label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-input" 
                            placeholder="08xxxxxxxxxx"
                            required
                        >
                    </div>

                    <!-- Date Input -->
                    <div class="form-group">
                        <label for="date" class="form-label">Tanggal</label>
                        <input 
                            type="date" 
                            id="date" 
                            name="date" 
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Time Input -->
                    <div class="form-group">
                        <label for="time" class="form-label">Jam</label>
                        <input 
                            type="time" 
                            id="time" 
                            name="time" 
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Number of People -->
                    <div class="form-group">
                        <label for="people" class="form-label">Jumlah Orang</label>
                        <select id="people" name="people" class="form-select" required>
                            <option value="">Pilih jumlah orang</option>
                            <option value="1">1 orang</option>
                            <option value="2">2 orang</option>
                            <option value="3">3 orang</option>
                            <option value="4">4 orang</option>
                            <option value="5+">5+ orang (Extra Person 10k each)</option>
                        </select>
                    </div>

                    <!-- Session Type -->
                    <div class="form-group">
                        <label for="sessionType" class="form-label">Jenis Sesi</label>
                        <select id="sessionType" name="sessionType" class="form-select" required>
                            <option value="">Pilih jenis sesi</option>
                            <option value="personal">Personal</option>
                            <option value="group">Group</option>
                            <option value="maternity">Maternity</option>
                            <option value="graduation">Graduation</option>
                            <option value="family">Family</option>
                        </select>
                    </div>

                    <!-- Special Requests -->
                    <div class="form-group">
                        <label for="notes" class="form-label">Permintaan Khusus (Opsional)</label>
                        <textarea 
                            id="notes" 
                            name="notes" 
                            class="form-input" 
                            rows="3"
                            placeholder="Ceritakan konsep atau permintaan khusus untuk sesi foto Anda..."
                        ></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                            </svg>
                            <span>Book Now</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation Component -->
    <x-bottom-nav current-route="group" />
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery Images
    const galleryImages = [
        '{{ asset("images/prewed.jpg") }}',
        '{{ asset("images/family.jpg") }}',
        '{{ asset("images/bsc.jpg") }}',
        '{{ asset("images/maternity.jpg") }}',
        '{{ asset("images/wisuda.jpg") }}'
    ];

    // Initialize Gallery
    function createPerfectSeamlessGallery() {
        const leftGallery = document.getElementById('leftGallery');
        const rightGallery = document.getElementById('rightGallery');
        
        if (!leftGallery || !rightGallery) return;

        const viewportHeight = window.innerHeight;
        const itemHeight = 88 + 12 + 24;
        const itemsPerScreen = Math.ceil(viewportHeight / itemHeight);
        const minCycles = Math.max(6, Math.ceil(itemsPerScreen / galleryImages.length) + 4);
        const totalRepetitions = minCycles;

        leftGallery.innerHTML = '';
        rightGallery.innerHTML = '';

        for (let cycle = 0; cycle < totalRepetitions; cycle++) {
            galleryImages.forEach((img, index) => {
                const item = document.createElement('div');
                item.className = 'gallery-item';
                item.innerHTML = `<img src="${img}" alt="Gallery ${index + 1}" loading="lazy">`;
                leftGallery.appendChild(item);
            });
        }
        
        const reversedImages = [...galleryImages].reverse();
        for (let cycle = 0; cycle < totalRepetitions; cycle++) {
            reversedImages.forEach((img, index) => {
                const item = document.createElement('div');
                item.className = 'gallery-item';
                item.innerHTML = `<img src="${img}" alt="Gallery ${index + 1}" loading="lazy">`;
                rightGallery.appendChild(item);
            });
        }

        const singleCycleItems = galleryImages.length;
        const baseSpeed = 5;
        const leftDuration = singleCycleItems * baseSpeed;
        const rightDuration = singleCycleItems * baseSpeed * 1.2;
        
        leftGallery.style.setProperty('--scroll-duration', `${leftDuration}s`);
        rightGallery.style.setProperty('--scroll-duration', `${rightDuration}s`);

        const singleCycleHeight = singleCycleItems * itemHeight;
        const totalHeight = singleCycleHeight * totalRepetitions;
        
        leftGallery.style.height = `${totalHeight}px`;
        rightGallery.style.height = `${totalHeight}px`;
    }

    createPerfectSeamlessGallery();

    // State Management
    let selectedPackage = null;
    
    // DOM Elements
    const packageCards = document.querySelectorAll('.package-card');
    const bookingForm = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    const successMessage = document.getElementById('successMessage');

    // Package Selection
    packageCards.forEach(card => {
        card.addEventListener('click', function() {
            packageCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            selectedPackage = this.getAttribute('data-package');
            
            if (navigator.vibrate) {
                navigator.vibrate(50);
            }
        });
    });

    // Form Submission to WhatsApp
    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!selectedPackage) {
            alert('Silakan pilih paket terlebih dahulu');
            return;
        }
        
        // Show loading state
        submitBtn.querySelector('span').textContent = 'Sending...';
        
        // Get form data
        const formData = new FormData(this);
        const name = formData.get('name');
        const phone = formData.get('phone');
        const date = formData.get('date');
        const time = formData.get('time');
        const people = formData.get('people');
        const sessionType = formData.get('sessionType');
        const notes = formData.get('notes') || 'Tidak ada';
        
        const packageNames = {
            'plain': 'PLAIN Package (IDR 300k)',
            'grande': 'GRANDE Package (IDR 500k)',
            'royal': 'ROYAL Package (IDR 700k)'
        };
        
        const message = `👨‍👩‍👧‍👦 *BOOKING GROUP SESSION* 👨‍👩‍👧‍👦

👤 *Nama:* ${name}
📱 *WhatsApp:* ${phone}

📦 *Paket:* ${packageNames[selectedPackage]}
📅 *Tanggal:* ${date}
⏰ *Jam:* ${time}
👥 *Jumlah Orang:* ${people}
📸 *Jenis Sesi:* ${sessionType}

💌 *Permintaan Khusus:*
${notes}

---
Terima kasih telah memilih Peace Picture Studio! 
Kami akan segera menghubungi Anda untuk konfirmasi detail lebih lanjut. 📸`;
        
        setTimeout(() => {
            submitBtn.querySelector('span').textContent = 'Book Now';
            successMessage.classList.add('show');
            
            const whatsappUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
            
            setTimeout(() => {
                bookingForm.reset();
                packageCards.forEach(c => c.classList.remove('selected'));
                selectedPackage = null;
                
                setTimeout(() => {
                    successMessage.classList.remove('show');
                }, 5000);
            }, 3000);
        }, 2000);
    });

    // Set minimum date to today
    const dateInput = document.getElementById('date');
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);

    // Performance optimizations
    function optimizePerformance() {
        const isMobile = window.innerWidth < 1280;
        const galleries = document.querySelectorAll('.gallery-scroll');
        
        if (isMobile) {
            galleries.forEach(gallery => {
                gallery.style.animationPlayState = 'paused';
            });
        } else {
            galleries.forEach(gallery => {
                gallery.style.animationPlayState = 'running';
            });
        }
    }

    optimizePerformance();
    window.addEventListener('resize', () => {
        optimizePerformance();
        setTimeout(createPerfectSeamlessGallery, 100);
    });
});
</script>
@endpush
