@extends('layouts.app')

@section('title', 'Baby Smash Cake - Peace Picture Studio')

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

    /* Cinematic Background - Playful Baby Theme */
    .cinematic-bg {
        background-position: center;
        background-size: cover;
        position: fixed;
        inset: 0;
        z-index: 0;
    }

    .cinematic-overlay {
        background: linear-gradient(135deg,
            rgba(251, 191, 36, 0.7) 0%,
            rgba(251, 146, 60, 0.5) 25%,
            rgba(252, 165, 165, 0.3) 50%,
            rgba(251, 146, 60, 0.5) 75%,
            rgba(251, 191, 36, 0.7) 100%);
        position: absolute;
        inset: 0;
        z-index: 1;
    }

    .cinematic-vignette {
        background: radial-gradient(ellipse at center,
            rgba(251, 191, 36, 0.1) 0%,
            rgba(251, 146, 60, 0.3) 50%,
            rgba(252, 165, 165, 0.6) 100%);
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
        background: rgba(251, 191, 36, 0.15);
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
        font-size: clamp(2rem, 7vw, 4.5rem);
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
        box-shadow: 0 20px 60px rgba(251, 191, 36, 0.3);
        border: 2px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        margin: 0 auto;
        display: block;
    }

    /* Package Card */
    .package-section {
        margin-bottom: 3rem;
        display: flex;
        justify-content: center;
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
        box-shadow: 0 8px 32px rgba(251, 191, 36, 0.2);
        max-width: 24rem;
        width: 100%;
    }

    .package-card:hover {
        transform: translateY(-8px) scale(1.02);
        background: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 60px rgba(251, 191, 36, 0.3);
    }

    .package-card.selected {
        transform: translateY(-8px) scale(1.02);
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: 0 20px 60px rgba(251, 191, 36, 0.4);
    }

    .package-card.selected::after {
        content: '✓';
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 2rem;
        height: 2rem;
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.875rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
    }

    .package-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: white;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .package-price {
        font-size: 1.25rem;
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
        content: '🎂';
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
        box-shadow: 0 12px 40px rgba(251, 191, 36, 0.2);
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
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2);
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
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border: none;
        border-radius: 2rem;
        cursor: pointer;
        transition: all 0.4s ease;
        box-shadow: 0 8px 32px rgba(251, 191, 36, 0.4);
        position: relative;
        overflow: hidden;
        min-width: 12rem;
        width: 100%;
        max-width: 20rem;
        margin: 0 auto;
    }

    .submit-btn:hover {
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 16px 48px rgba(251, 191, 36, 0.5);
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
    .animate-fade-in:nth-child(4) { animation-delay: 0.4s; }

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
    <div class="cinematic-bg" style="background-image: url('{{ asset('images/bsc.jpg') }}');">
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
                <h1 class="hero-title font-dancing">Baby Smash Cake</h1>
                <p class="hero-description">
                    Celebrate your little one's first birthday with adorable cake smashing memories
                </p>
            </div>

            <!-- Pricing Image Section -->
            <div class="pricing-image-section animate-fade-in">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/Bsc.jpg-kdcxtNnqu6sc1fKnI4lMdn7ATXiWzu.jpeg" alt="Baby Smash Cake Pricing" class="pricing-image">
            </div>

            <!-- Package Section -->
            <div class="package-section animate-fade-in">
                <div class="package-card" data-package="baby-smash-cake">
                    <h3 class="package-title font-dancing">Baby Smash Cake</h3>
                    <div class="package-price">IDR 550K</div>
                    <ul class="package-features">
                        <li>30 Minutes Photoshoot</li>
                        <li>1 Concept background</li>
                        <li>10 Edits Photos</li>
                        <li>1 Printed + Frame 12Rs</li>
                        <li>Max 2 Wardrobes</li>
                        <li>Google Drive 1 Month</li>
                    </ul>
                    <div style="font-size: 0.75rem; color: rgba(255,255,255,0.7); margin-top: 0.5rem; text-align: center;">
                        Note: Cake Not From Studio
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
                    <!-- Child Name Input -->
                    <div class="form-group">
                        <label for="childName" class="form-label">Nama Anak</label>
                        <input 
                            type="text" 
                            id="childName" 
                            name="childName" 
                            class="form-input" 
                            placeholder="Masukkan nama anak"
                            required
                        >
                    </div>

                    <!-- Parent Name -->
                    <div class="form-group">
                        <label for="parentName" class="form-label">Nama Orang Tua</label>
                        <input 
                            type="text" 
                            id="parentName" 
                            name="parentName" 
                            class="form-input" 
                            placeholder="Nama lengkap orang tua"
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

                    <!-- Birth Date Input -->
                    <div class="form-group">
                        <label for="birthDate" class="form-label">Tanggal Lahir Anak</label>
                        <input 
                            type="date" 
                            id="birthDate" 
                            name="birthDate" 
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Session Date -->
                    <div class="form-group">
                        <label for="sessionDate" class="form-label">Tanggal Sesi Foto</label>
                        <input 
                            type="date" 
                            id="sessionDate" 
                            name="sessionDate" 
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Session Time Input -->
                    <div class="form-group">
                        <label for="sessionTime" class="form-label">Jam Sesi</label>
                        <input 
                            type="time" 
                            id="sessionTime" 
                            name="sessionTime" 
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Number of People -->
                    <div class="form-group">
                        <label for="people" class="form-label">Jumlah Orang</label>
                        <select id="people" name="people" class="form-select" required>
                            <option value="">Pilih jumlah orang</option>
                            <option value="2-3">2-3 orang (Orang tua + Anak)</option>
                            <option value="4-5">4-5 orang (Keluarga kecil)</option>
                            <option value="6-8">6-8 orang (Keluarga besar)</option>
                            <option value="9+">9+ orang (Extended family + Extra Person 10k each)</option>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.87c1.355 0 2.697.055 4.024.165C17.155 8.51 18 9.473 18 10.608v2.513m-3-4.87v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.38a48.474 48.474 0 00-6-.37c-2.032 0-4.034.125-6 .37m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.17c0 .62-.504 1.124-1.124 1.124H4.124A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M12.265 3.11a.375.375 0 11-.53 0L12 2.845l.265.265zm-3 0a.375.375 0 11-.53 0L9 2.845l.265.265zm6 0a.375.375 0 11-.53 0L15 2.845l.265.265z"></path>
                            </svg>
                            <span>Book Now</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation Component -->
    <x-bottom-nav current-route="baby" />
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

    // DOM Elements
    const bookingForm = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    const successMessage = document.getElementById('successMessage');

    // Form Submission to WhatsApp
    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        submitBtn.querySelector('span').textContent = 'Sending...';
        
        // Get form data
        const formData = new FormData(this);
        const childName = formData.get('childName');
        const parentName = formData.get('parentName');
        const phone = formData.get('phone');
        const birthDate = formData.get('birthDate');
        const sessionDate = formData.get('sessionDate');
        const sessionTime = formData.get('sessionTime');
        const people = formData.get('people');
        const notes = formData.get('notes') || 'Tidak ada';
        
        const message = `🎂 *BOOKING BABY SMASH CAKE SESSION* 🎂

👶 *Nama Anak:* ${childName}
👨‍👩‍👧‍👦 *Nama Orang Tua:* ${parentName}
📱 *WhatsApp:* ${phone}

📦 *Paket:* Baby Smash Cake (IDR 550K)
🎂 *Tanggal Lahir Anak:* ${birthDate}
📅 *Tanggal Sesi Foto:* ${sessionDate}
⏰ *Jam Sesi:* ${sessionTime}
👥 *Jumlah Orang:* ${people}

💌 *Permintaan Khusus:*
${notes}

---
Terima kasih telah memilih Peace Picture Studio! 
Kami akan segera menghubungi Anda untuk konfirmasi detail lebih lanjut. 🎉

*Note: Cake Not From Studio`;
        
        setTimeout(() => {
            submitBtn.querySelector('span').textContent = 'Book Now';
            successMessage.classList.add('show');
            
            const whatsappUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
            
            setTimeout(() => {
                bookingForm.reset();
                
                setTimeout(() => {
                    successMessage.classList.remove('show');
                }, 5000);
            }, 3000);
        }, 2000);
    });

    // Set date constraints
    const birthDateInput = document.getElementById('birthDate');
    const sessionDateInput = document.getElementById('sessionDate');
    
    // Birth date should be at least 1 year ago for smash cake
    const oneYearAgo = new Date();
    oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);
    const maxBirthDate = oneYearAgo.toISOString().split('T')[0];
    birthDateInput.setAttribute('max', maxBirthDate);
    
    // Birth date minimum (reasonable range for babies)
    const twoYearsAgo = new Date();
    twoYearsAgo.setFullYear(twoYearsAgo.getFullYear() - 2);
    const minBirthDate = twoYearsAgo.toISOString().split('T')[0];
    birthDateInput.setAttribute('min', minBirthDate);
    
    // Session date should be in the future
    const today = new Date().toISOString().split('T')[0];
    sessionDateInput.setAttribute('min', today);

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
