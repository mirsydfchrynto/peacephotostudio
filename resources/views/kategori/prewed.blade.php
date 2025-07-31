@extends('layouts.app')

@section('title', 'Pre-Wedding Session - Peace Picture Studio')

@push('styles')
<style>
    /* Import Dancing Script Font */
    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap');
    
    /* Base Styles */
    html, body {
        height: 100%;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        overflow-x: hidden;
        overflow-y: auto;
        background: #000;
        margin: 0;
        padding: 0;
    }
    
    .font-dancing {
        font-family: 'Dancing Script', cursive;
    }
    
    /* Main Container */
    .main-container {
        min-height: 100vh;
        position: relative;
        padding-bottom: 5rem;
        overflow: visible;
    }
    
    /* Cinematic Background */
    .cinematic-bg {
        background-position: center;
        background-size: cover;
        position: fixed;
        inset: 0;
        z-index: 0;
        filter: brightness(0.7) contrast(1.1);
    }
    
    .cinematic-overlay {
        background: linear-gradient(135deg,
            rgba(0, 0, 0, 0.90) 0%,
            rgba(0, 0, 0, 0.82) 25%,
            rgba(0, 0, 0, 0.75) 50%,
            rgba(0, 0, 0, 0.82) 75%,
            rgba(0, 0, 0, 0.90) 100%);
        position: absolute;
        inset: 0;
        z-index: 1;
    }
    
    .cinematic-vignette {
        background: radial-gradient(ellipse at center,
            rgba(0, 0, 0, 0.1) 0%,
            rgba(0, 0, 0, 0.4) 50%,
            rgba(0, 0, 0, 0.8) 100%);
        position: absolute;
        inset: 0;
        z-index: 2;
    }
    
    /* Side Galleries */
    .side-panel {
        position: fixed;
        top: 0;
        bottom: 0;
        width: 7rem;
        background: rgba(0, 0, 0, 0.12);
        backdrop-filter: blur(15px) saturate(1.2);
        -webkit-backdrop-filter: blur(15px) saturate(1.2);
        z-index: 3;
        display: none;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.3s ease;
    }
    
    @media (min-width: 1280px) {
        .side-panel {
            display: block;
        }
        .main-content {
            margin-left: 7rem;
            margin-right: 7rem;
        }
    }
    
    @media (min-width: 1440px) {
        .side-panel {
            width: 8rem;
        }
        .main-content {
            margin-left: 8rem;
            margin-right: 8rem;
        }
    }
    
    @media (min-width: 1920px) {
        .side-panel {
            width: 9rem;
        }
        .main-content {
            margin-left: 9rem;
            margin-right: 9rem;
        }
    }
    
    /* Gallery System */
    .gallery-container {
        height: 100%;
        overflow: hidden;
        position: relative;
        mask: linear-gradient(180deg, 
            transparent 0%, 
            black 10%, 
            black 90%, 
            transparent 100%);
        -webkit-mask: linear-gradient(180deg, 
            transparent 0%, 
            black 10%, 
            black 90%, 
            transparent 100%);
    }
    
    .gallery-scroll {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding: 2rem 0.75rem;
        will-change: transform;
        position: absolute;
        width: 100%;
        animation-fill-mode: none;
        animation-iteration-count: infinite;
        animation-timing-function: linear;
    }
    
    .gallery-scroll.up {
        animation: scrollUpSeamless var(--scroll-duration, 45s) linear infinite;
    }
    
    .gallery-scroll.down {
        animation: scrollDownSeamless var(--scroll-duration, 55s) linear infinite;
    }
    
    .gallery-scroll:hover {
        animation-play-state: paused;
    }
    
    .gallery-item {
        flex-shrink: 0;
        padding: 0.25rem;
        transform: translateZ(0);
    }
    
    .gallery-item img {
        width: 100%;
        height: 4.5rem;
        object-fit: cover;
        border-radius: 0.75rem;
        opacity: 0.35;
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        filter: grayscale(0.3) brightness(0.9);
    }
    
    @media (min-width: 1440px) {
        .gallery-item img {
            height: 5rem;
        }
    }
    
    .gallery-item:hover img {
        opacity: 0.8;
        transform: scale(1.05);
        border-color: rgba(255, 255, 255, 0.25);
        filter: grayscale(0) brightness(1.1);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
    }
    
    /* PERFECT CENTERED CONTENT LAYOUT */
    .content-wrapper {
        position: relative;
        z-index: 20;
        padding: clamp(1.5rem, 3vw, 2.5rem) clamp(1rem, 2vw, 1.5rem) clamp(5rem, 6vw, 6rem);
        min-height: 100vh;
        overflow: visible;
        display: flex;
        flex-direction: column;
        align-items: center;
        max-width: 100vw;
    }
    
    /* OPTIMIZED HERO SECTION */
    .hero-section {
        text-align: center;
        margin-bottom: clamp(2rem, 4vw, 3rem);
        position: relative;
        z-index: 10;
        width: 100%;
        max-width: 900px;
        padding: 0 clamp(1rem, 2vw, 1.5rem);
    }
    
    .studio-brand {
        font-size: clamp(0.75rem, 1.2vw, 0.875rem);
        font-weight: 300;
        letter-spacing: 0.3em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.6));
    }
    
    .hero-title {
        font-size: clamp(2.5rem, 7vw, 4.5rem);
        line-height: 0.95;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 40%, #e2e8f0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 400;
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.8));
    }
    
    .hero-description {
        font-size: clamp(0.875rem, 1.4vw, 1rem);
        line-height: 1.7;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 300;
        max-width: 42rem;
        margin: 0 auto;
        filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.5));
    }
    
    /* PERFECT CENTERED MAIN GRID */
    .content-grid {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: clamp(1.5rem, 3vw, 2.5rem);
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        position: relative;
        padding: 0 clamp(1rem, 2vw, 1.5rem);
    }
    
    @media (min-width: 1024px) {
        .content-grid {
            max-width: 950px;
        }
    }
    
    /* CENTERED PRICING SECTION */
    .pricing-section {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        position: relative;
    }
    
    .pricing-image {
        max-width: 100%;
        width: 100%;
        max-width: clamp(320px, 50vw, 420px);
        height: auto;
        border-radius: clamp(1rem, 2vw, 1.5rem);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        border: 2px solid rgba(255, 255, 255, 0.12);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        transform: translateZ(0);
    }
    
    .pricing-image:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
        border-color: rgba(255, 255, 255, 0.25);
    }
    
    /* CENTERED PACKAGE CARDS */
    .packages-section {
        display: flex;
        flex-direction: column;
        gap: clamp(1.25rem, 2.5vw, 1.75rem);
        width: 100%;
        max-width: 600px;
        align-items: center;
    }
    
    @media (min-width: 768px) {
        .packages-section {
            flex-direction: row;
            gap: clamp(1.5rem, 3vw, 2rem);
            justify-content: center;
        }
    }
    
    .package-card {
        background: rgba(255, 255, 255, 0.08);
        border: 2px solid rgba(255, 255, 255, 0.15);
        border-radius: clamp(0.875rem, 1.5vw, 1.25rem);
        padding: clamp(1.25rem, 2.5vw, 1.75rem);
        backdrop-filter: blur(20px) saturate(1.2);
        -webkit-backdrop-filter: blur(20px) saturate(1.2);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transform: translateZ(0);
        width: 100%;
        max-width: 280px;
        flex: 1;
    }
    
    .package-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
            rgba(255, 255, 255, 0.1) 0%,
            transparent 50%,
            rgba(255, 255, 255, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .package-card:hover {
        border-color: rgba(255, 255, 255, 0.35);
        background: rgba(255, 255, 255, 0.12);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.4);
    }
    
    .package-card:hover::before {
        opacity: 1;
    }
    
    .package-card.selected {
        border-color: rgba(255, 255, 255, 0.6);
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0 20px 60px rgba(255, 255, 255, 0.1);
    }
    
    .package-card.selected::before {
        opacity: 1;
    }
    
    .package-header {
        text-align: center;
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        position: relative;
        z-index: 10;
    }
    
    .package-title {
        font-size: clamp(1.25rem, 2.2vw, 1.5rem);
        font-weight: 600;
        color: white;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .package-card:hover .package-title {
        color: #ffffff;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        transform: scale(1.05);
    }
    
    .package-price {
        font-size: clamp(1.125rem, 1.8vw, 1.25rem);
        font-weight: 700;
        color: rgba(255, 255, 255, 0.9);
        transition: all 0.3s ease;
    }
    
    .package-card:hover .package-price {
        color: white;
        transform: scale(1.05);
    }
    
    .package-features {
        list-style: none;
        padding: 0;
        margin: 0;
        position: relative;
        z-index: 10;
    }
    
    .package-features li {
        font-size: clamp(0.75rem, 1.4vw, 0.875rem);
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        transform: translateX(0);
    }
    
    .package-card:hover .package-features li {
        color: rgba(255, 255, 255, 0.95);
        transform: translateX(4px);
    }
    
    .package-features li::before {
        content: '♥';
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        font-weight: bold;
        transition: all 0.3s ease;
        transform: scale(1);
    }
    
    .package-card:hover .package-features li::before {
        color: rgba(255, 255, 255, 0.9);
        transform: scale(1.2);
    }
    
    /* PERFECTLY CENTERED BOOKING FORM */
    .booking-section {
        width: 100%;
        max-width: 850px;
        background: rgba(255, 255, 255, 0.08);
        border: 2px solid rgba(255, 255, 255, 0.15);
        border-radius: clamp(1.25rem, 2vw, 1.75rem);
        padding: clamp(1.75rem, 3.5vw, 2.5rem);
        backdrop-filter: blur(25px) saturate(1.3);
        -webkit-backdrop-filter: blur(25px) saturate(1.3);
        margin-top: clamp(2rem, 4vw, 3rem);
        position: relative;
        overflow: hidden;
    }
    
    .booking-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg,
            transparent,
            rgba(255, 255, 255, 0.3),
            transparent);
    }
    
    .booking-title {
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 600;
        color: white;
        text-align: center;
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
        position: relative;
        z-index: 10;
    }
    
    .booking-title::after {
        content: '';
        position: absolute;
        bottom: -0.75rem;
        left: 50%;
        transform: translateX(-50%);
        width: 4rem;
        height: 2px;
        background: linear-gradient(90deg, 
            transparent, 
            rgba(255, 255, 255, 0.6), 
            transparent);
        border-radius: 1px;
    }
    
    /* PACKAGE SELECTION NOTICE */
    .package-notice {
        background: linear-gradient(135deg, 
            rgba(59, 130, 246, 0.15) 0%, 
            rgba(59, 130, 246, 0.08) 100%);
        border: 1px solid rgba(59, 130, 246, 0.3);
        border-radius: clamp(0.625rem, 1.2vw, 0.875rem);
        padding: clamp(1rem, 2vw, 1.5rem);
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
        color: #93c5fd;
        font-size: clamp(0.8125rem, 1.4vw, 0.875rem);
        text-align: center;
        backdrop-filter: blur(15px);
        box-shadow: 0 8px 32px rgba(59, 130, 246, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
    }
    
    .package-notice.hidden {
        opacity: 0;
        transform: translateY(-10px);
        pointer-events: none;
    }
    
    .package-notice svg {
        width: 1.25rem;
        height: 1.25rem;
        flex-shrink: 0;
    }
    
    /* OPTIMIZED FORM GRID */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: clamp(1.25rem, 2.5vw, 1.75rem);
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
    }
    
    @media (min-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr 1fr;
            gap: clamp(1.5rem, 3vw, 2rem);
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        position: relative;
    }
    
    .form-label {
        font-size: clamp(0.8125rem, 1.4vw, 0.875rem);
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 0.75rem;
        transition: color 0.3s ease;
        position: relative;
        z-index: 10;
    }
    
    .form-group:focus-within .form-label {
        color: white;
    }
    
    .form-input, .form-select {
        padding: clamp(0.75rem, 1.8vw, 1rem) clamp(1rem, 2vw, 1.25rem);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: clamp(0.5rem, 1vw, 0.75rem);
        background: rgba(255, 255, 255, 0.08);
        font-size: clamp(0.8125rem, 1.4vw, 0.875rem);
        color: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
        font-family: inherit;
        position: relative;
        z-index: 10;
    }
    
    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.6);
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .form-input:hover, .form-select:hover {
        border-color: rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.12);
    }
    
    .form-input::placeholder {
        color: rgba(255, 255, 255, 0.5);
        transition: color 0.3s ease;
    }
    
    .form-input:focus::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }
    
    /* DYNAMIC BACKGROUND SELECTION */
    .background-section {
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
        transition: all 0.3s ease;
    }
    
    .background-section.disabled {
        opacity: 0.5;
        pointer-events: none;
    }
    
    .background-title {
        font-size: clamp(0.9375rem, 1.6vw, 1rem);
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        text-align: center;
        position: relative;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }
    
    .background-counter {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        padding: 0.25rem 0.75rem;
        font-size: clamp(0.75rem, 1.2vw, 0.8125rem);
        font-weight: 600;
        color: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .background-counter.warning {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
        color: #fca5a5;
    }
    
    .background-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
        gap: clamp(0.875rem, 1.8vw, 1.25rem);
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        justify-items: center;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }
    
    @media (min-width: 640px) {
        .background-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (min-width: 1024px) {
        .background-grid {
            grid-template-columns: repeat(6, 1fr);
        }
    }
    
    .background-option {
        background: rgba(255, 255, 255, 0.08);
        border: 2px solid rgba(255, 255, 255, 0.15);
        border-radius: clamp(0.625rem, 1.2vw, 0.875rem);
        padding: clamp(0.625rem, 1.2vw, 0.875rem);
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: center;
        position: relative;
        overflow: hidden;
        transform: translateZ(0);
        width: 100%;
        max-width: 130px;
    }
    
    .background-option::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
            rgba(255, 255, 255, 0.1) 0%,
            transparent 50%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .background-option:hover:not(.disabled) {
        border-color: rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.12);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .background-option:hover:not(.disabled)::before {
        opacity: 1;
    }
    
    .background-option.selected {
        border-color: rgba(255, 255, 255, 0.7);
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 12px 40px rgba(255, 255, 255, 0.1);
    }
    
    .background-option.selected::before {
        opacity: 1;
    }
    
    /* DISABLED BACKGROUND STATE */
    .background-option.disabled {
        opacity: 0.3;
        cursor: not-allowed;
        filter: grayscale(1);
        transform: scale(0.95);
    }
    
    .background-option.disabled::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        border-radius: inherit;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .background-option.disabled::after {
        content: '🔒';
        font-size: 1.5rem;
        color: rgba(255, 255, 255, 0.6);
    }
    
    .background-image {
        width: 100%;
        height: clamp(70px, 12vw, 85px);
        object-fit: cover;
        border-radius: calc(clamp(0.625rem, 1.2vw, 0.875rem) - 4px);
        margin-bottom: clamp(0.5rem, 1vw, 0.75rem);
        transition: all 0.3s ease;
        filter: brightness(0.9) contrast(1.1);
    }
    
    .background-option:hover:not(.disabled) .background-image {
        filter: brightness(1.1) contrast(1.2);
        transform: scale(1.05);
    }
    
    .background-option.selected .background-image {
        filter: brightness(1.2) contrast(1.3);
        transform: scale(1.05);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
    }
    
    .background-name {
        font-size: clamp(0.6875rem, 1.1vw, 0.75rem);
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .background-option:hover:not(.disabled) .background-name,
    .background-option.selected .background-name {
        color: white;
    }
    
    /* CENTERED EXTRA ITEMS */
    .extras-section {
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
    }
    
    .extras-title {
        font-size: clamp(0.9375rem, 1.6vw, 1rem);
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: clamp(1rem, 2vw, 1.5rem);
        text-align: center;
        position: relative;
        z-index: 10;
    }
    
    .extras-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: clamp(1rem, 2vw, 1.25rem);
        justify-items: center;
    }
    
    @media (min-width: 768px) {
        .extras-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    
    @media (min-width: 1024px) {
        .extras-grid {
            grid-template-columns: 1fr 1fr 1fr;
        }
    }
    
    .extras-category {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: clamp(0.625rem, 1.2vw, 0.875rem);
        padding: clamp(1rem, 2vw, 1.25rem);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        width: 100%;
        max-width: 280px;
    }
    
    .extras-category::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg,
            transparent,
            rgba(255, 255, 255, 0.2),
            transparent);
        transform: translateX(-100%);
        transition: transform 0.6s ease;
    }
    
    .extras-category:hover::before {
        transform: translateX(100%);
    }
    
    .extras-category:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .category-title {
        font-size: clamp(0.8125rem, 1.4vw, 0.875rem);
        font-weight: 600;
        color: white;
        margin-bottom: clamp(0.75rem, 1.5vw, 1rem);
        text-align: center;
        position: relative;
        z-index: 10;
    }
    
    .extra-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        padding: 0.5rem 0;
        transition: all 0.3s ease;
        border-radius: 0.375rem;
    }
    
    .extra-item:hover {
        background: rgba(255, 255, 255, 0.05);
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    .extra-item:last-child {
        margin-bottom: 0;
    }
    
    .extra-info {
        flex: 1;
        position: relative;
        z-index: 10;
    }
    
    .extra-name {
        font-size: clamp(0.6875rem, 1.1vw, 0.75rem);
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .extra-item:hover .extra-name {
        color: white;
    }
    
    .extra-price {
        font-size: clamp(0.6875rem, 1.1vw, 0.75rem);
        color: rgba(255, 255, 255, 0.6);
        margin-right: 0.75rem;
        transition: color 0.3s ease;
        font-weight: 500;
    }
    
    .extra-item:hover .extra-price {
        color: rgba(255, 255, 255, 0.8);
    }
    
    .extra-checkbox {
        width: 18px;
        height: 18px;
        accent-color: rgba(255, 255, 255, 0.8);
        cursor: pointer;
        transition: all 0.3s ease;
        transform: scale(1);
    }
    
    .extra-checkbox:hover {
        transform: scale(1.1);
    }
    
    .extra-checkbox:checked {
        transform: scale(1.2);
    }
    
    /* CENTERED NOTES SECTION */
    .notes-section {
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
    }
    
    .notes-textarea {
        width: 100%;
        min-height: clamp(80px, 15vw, 120px);
        padding: clamp(0.75rem, 1.8vw, 1rem) clamp(1rem, 2vw, 1.25rem);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: clamp(0.5rem, 1vw, 0.75rem);
        background: rgba(255, 255, 255, 0.08);
        font-size: clamp(0.8125rem, 1.4vw, 0.875rem);
        color: white;
        resize: vertical;
        font-family: inherit;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
    }
    
    .notes-textarea:focus {
        outline: none;
        border-color: rgba(255, 255, 255, 0.6);
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .notes-textarea:hover {
        border-color: rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.12);
    }
    
    .notes-textarea::placeholder {
        color: rgba(255, 255, 255, 0.5);
        transition: color 0.3s ease;
    }
    
    .notes-textarea:focus::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }
    
    /* CENTERED TOTAL AND SUBMIT */
    .total-section {
        text-align: center;
        margin-bottom: 1.5rem;
    }
    
    .total-price {
        font-size: clamp(1.25rem, 2.5vw, 1.5rem);
        font-weight: 800;
        color: white;
        margin-bottom: clamp(1.25rem, 2.5vw, 1.5rem);
        transition: all 0.3s ease;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        position: relative;
    }
    
    .total-price.updating {
        animation: priceUpdate 0.3s ease-out;
    }
    
    @keyframes priceUpdate {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); color: #ffffff; }
        100% { transform: scale(1); }
    }
    
    .submit-btn {
        width: 100%;
        max-width: 320px;
        padding: clamp(1rem, 2vw, 1.25rem) clamp(2rem, 4vw, 2.5rem);
        background: linear-gradient(135deg, 
            rgba(255, 255, 255, 0.15) 0%, 
            rgba(255, 255, 255, 0.1) 100%);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: clamp(0.625rem, 1.2vw, 0.875rem);
        color: white;
        font-size: clamp(0.875rem, 1.6vw, 1rem);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(15px);
        position: relative;
        overflow: hidden;
        transform: translateZ(0);
    }
    
    .submit-btn::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg,
            rgba(255, 255, 255, 0.2) 0%,
            rgba(255, 255, 255, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .submit-btn:hover {
        background: linear-gradient(135deg, 
            rgba(255, 255, 255, 0.25) 0%, 
            rgba(255, 255, 255, 0.15) 100%);
        border-color: rgba(255, 255, 255, 0.6);
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 16px 48px rgba(0, 0, 0, 0.3);
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    
    .submit-btn:hover::before {
        opacity: 1;
    }
    
    .submit-btn:active {
        transform: translateY(-2px) scale(1.01);
        transition: transform 0.1s ease;
    }
    
    .submit-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none !important;
        box-shadow: none !important;
    }
    
    .submit-btn.loading {
        animation: buttonLoading 1s ease-in-out infinite;
    }
    
    @keyframes buttonLoading {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    /* SUCCESS MESSAGE */
    .success-message {
        background: linear-gradient(135deg, 
            rgba(34, 197, 94, 0.2), 
            rgba(34, 197, 94, 0.1));
        border: 1px solid rgba(34, 197, 94, 0.4);
        border-radius: clamp(0.625rem, 1.2vw, 0.875rem);
        padding: clamp(1rem, 2vw, 1.5rem);
        margin-bottom: 1.5rem;
        color: #86efac;
        font-size: clamp(0.8125rem, 1.4vw, 0.875rem);
        text-align: center;
        display: none;
        backdrop-filter: blur(15px);
        box-shadow: 0 8px 32px rgba(34, 197, 94, 0.1);
    }
    
    .success-message.show {
        display: block;
        animation: successSlideIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    @keyframes successSlideIn {
        from {
            opacity: 0;
            transform: translateY(-20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    /* ANIMATIONS */
    @keyframes scrollUpSeamless {
        0% { transform: translateY(0); }
        100% { transform: translateY(-50%); }
    }
    
    @keyframes scrollDownSeamless {
        0% { transform: translateY(-50%); }
        100% { transform: translateY(0); }
    }
    
    /* PERFECT RESPONSIVE DESIGN */
    @media (max-width: 480px) {
        .content-wrapper {
            padding: 1.5rem 1rem 5rem;
        }
        
        .hero-title {
            font-size: 2.25rem;
        }
        
        .booking-section {
            padding: 1.5rem;
        }
        
        .background-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .extras-grid {
            grid-template-columns: 1fr;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .packages-section {
            flex-direction: column;
        }
    }
    
    @media (max-width: 640px) {
        .background-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (min-width: 2560px) {
        .content-grid {
            max-width: 1100px;
        }
        
        .side-panel {
            width: 10rem;
        }
        
        .main-content {
            margin-left: 10rem;
            margin-right: 10rem;
        }
    }
    
    /* PERFORMANCE OPTIMIZATIONS */
    .side-panel:hover .gallery-scroll {
        animation-play-state: paused;
    }
    
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
        
        .gallery-scroll {
            animation: none !important;
        }
    }
    
    /* ACCESSIBILITY */
    .package-card:focus-visible,
    .background-option:focus-visible,
    .submit-btn:focus-visible,
    .form-input:focus-visible,
    .form-select:focus-visible,
    .notes-textarea:focus-visible {
        outline: 3px solid rgba(255, 255, 255, 0.8);
        outline-offset: 4px;
        border-color: rgba(255, 255, 255, 0.6);
    }
    
    /* TOUCH INTERACTIONS */
    @media (hover: none) and (pointer: coarse) {
        .package-card:active,
        .background-option:active,
        .submit-btn:active {
            transform: scale(0.98);
            transition: transform 0.1s ease;
        }
        
        .pricing-image:active {
            transform: scale(0.98);
        }
    }
    
    /* PRINT STYLES */
    @media print {
        .side-panel,
        .cinematic-bg,
        .cinematic-overlay,
        .cinematic-vignette {
            display: none !important;
        }
        
        .main-content {
            margin: 0 !important;
        }
        
        .content-wrapper {
            padding: 1rem !important;
        }
        
        * {
            background: white !important;
            color: black !important;
            box-shadow: none !important;
        }
    }
    
    /* HIGH CONTRAST MODE */
    @media (prefers-contrast: high) {
        .package-card,
        .background-option,
        .extras-category,
        .form-input,
        .form-select,
        .notes-textarea {
            border-width: 2px;
        }
    }
</style>
@endpush

@section('content')
<div class="main-container w-full">
    <!-- Cinematic Background -->
    <div class="cinematic-bg" style="background-image: url('{{ asset('images/prewed.jpg') }}');">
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
    <div class="content-wrapper main-content">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="studio-brand">PEACEPHOTOSTUDIO</div>
            <h1 class="hero-title font-dancing">Pre-Wedding</h1>
            <p class="hero-description">
                Beautiful and Full Histories - Capture your eternal love story with romantic and elegant pre-wedding photography sessions that will create memories to last a lifetime
            </p>
        </div>
        
        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Pricing Image Section -->
            <div class="pricing-section">
                <img src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/Prewed.jpg-UpLSsznphTm6fDHHEB4n3XtwwqqT8d.jpeg" alt="Pre-Wedding Package Flyer" class="pricing-image" loading="lazy">
            </div>
            
            <!-- Package Cards Section -->
            <div class="packages-section">
                <!-- Prewed I Package -->
                <div class="package-card" data-package="prewed1" data-price="700000" data-backgrounds="2" tabindex="0" role="button" aria-label="Select Prewed I Package">
                    <div class="package-header">
                        <h3 class="package-title font-dancing">Prewed I</h3>
                        <div class="package-price">IDR 700k</div>
                    </div>
                    <ul class="package-features">
                        <li>50 Menit Photosession</li>
                        <li>2 Background Options</li>
                        <li>20 Edited Photos</li>
                        <li>Max 1 Wardrobe Change</li>
                        <li>1 Photo Printed 12rs + Frame</li>
                        <li>Google Drive Access (1 Month)</li>
                    </ul>
                </div>
                
                <!-- Prewed II Package -->
                <div class="package-card" data-package="prewed2" data-price="1000000" data-backgrounds="3" tabindex="0" role="button" aria-label="Select Prewed II Package">
                    <div class="package-header">
                        <h3 class="package-title font-dancing">Prewed II</h3>
                        <div class="package-price">IDR 1000k</div>
                    </div>
                    <ul class="package-features">
                        <li>70 Menit Photosession</li>
                        <li>3 Background Options</li>
                        <li>40 Edited Photos</li>
                        <li>Max 2 Wardrobe Changes</li>
                        <li>2 Photos Printed 16rs + Frame</li>
                        <li>Google Drive Access (1 Month)</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Booking Form Section -->
        <div class="booking-section">
            <h2 class="booking-title font-dancing">Book Your Dream Session</h2>
            
            <!-- Package Selection Notice -->
            <div class="package-notice" id="packageNotice" role="alert" aria-live="polite">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Silakan pilih paket terlebih dahulu untuk melihat pilihan background yang tersedia</span>
            </div>
            
            <div class="success-message" id="successMessage" role="alert" aria-live="polite">
                <svg class="inline w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Booking request sent successfully! We'll contact you soon via WhatsApp.
            </div>
            
            <form id="bookingForm" novalidate>
                <!-- Basic Information -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="contactName" class="form-label">Nama Kontak</label>
                        <input type="text" id="contactName" name="contactName" class="form-input" placeholder="Nama lengkap" required aria-describedby="contactName-error">
                        <div id="contactName-error" class="error-message" role="alert" aria-live="polite"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label">Nomor WhatsApp</label>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="08xxxxxxxxxx" required pattern="[0-9]{10,15}" aria-describedby="phone-error">
                        <div id="phone-error" class="error-message" role="alert" aria-live="polite"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="date" class="form-label">Tanggal Pemotretan</label>
                        <input type="date" id="date" name="date" class="form-input" required aria-describedby="date-error">
                        <div id="date-error" class="error-message" role="alert" aria-live="polite"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="time" class="form-label">Waktu Pemotretan</label>
                        <select id="time" name="time" class="form-select" required aria-describedby="time-error">
                            <option value="">Pilih waktu pemotretan</option>
                            <option value="sunrise">Sunrise (05:30 - 07:30)</option>
                            <option value="morning">Morning (08:00 - 10:00)</option>
                            <option value="afternoon">Afternoon (15:00 - 17:00)</option>
                            <option value="golden-hour">Golden Hour (17:30 - 19:00)</option>
                        </select>
                        <div id="time-error" class="error-message" role="alert" aria-live="polite"></div>
                    </div>
                </div>
                
                <!-- Dynamic Background Selection -->
                <div class="background-section disabled" id="backgroundSection">
                    <div class="background-title">
                        <span>Pilih Background</span>
                        <div class="background-counter" id="backgroundCounter">0/0 dipilih</div>
                    </div>
                    <div class="background-grid" role="group" aria-label="Background selection">
                        <div class="background-option disabled" data-background="pure-white" data-name="Pure White" tabindex="0" role="button" aria-label="Select Pure White background">
                            <img src="{{ asset('images/white.png') }}" alt="Pure White Studio Background" class="background-image" loading="lazy">
                            <div class="background-name">Pure White</div>
                        </div>
                        
                        <div class="background-option disabled" data-background="prewed" data-name="Prewed Classic" tabindex="0" role="button" aria-label="Select Prewed Classic background">
                            <img src="{{ asset('images/prewed.jpg') }}" alt="Prewed Classic Background" class="background-image" loading="lazy">
                            <div class="background-name">Prewed Classic</div>
                        </div>
                        
                        <div class="background-option disabled" data-background="family" data-name="Family Style" tabindex="0" role="button" aria-label="Select Family Style background">
                            <img src="{{ asset('images/family.jpg') }}" alt="Family Style Background" class="background-image" loading="lazy">
                            <div class="background-name">Family Style</div>
                        </div>
                        
                        <div class="background-option disabled" data-background="maternity" data-name="Maternity" tabindex="0" role="button" aria-label="Select Maternity background">
                            <img src="{{ asset('images/maternity.jpg') }}" alt="Maternity Background" class="background-image" loading="lazy">
                            <div class="background-name">Maternity</div>
                        </div>
                        
                        <div class="background-option disabled" data-background="graduation" data-name="Graduation" tabindex="0" role="button" aria-label="Select Graduation background">
                            <img src="{{ asset('images/wisuda.jpg') }}" alt="Graduation Background" class="background-image" loading="lazy">
                            <div class="background-name">Graduation</div>
                        </div>
                        
                        <div class="background-option disabled" data-background="baby" data-name="Baby Theme" tabindex="0" role="button" aria-label="Select Baby Theme background">
                            <img src="{{ asset('images/bsc.jpg') }}" alt="Baby Theme Background" class="background-image" loading="lazy">
                            <div class="background-name">Baby Theme</div>
                        </div>
                    </div>
                </div>
                
                <!-- Extra Items -->
                <div class="extras-section">
                    <div class="extras-title">Extra Item (Tambahan Opsional)</div>
                    <div class="extras-grid">
                        <!-- Cetak Foto -->
                        <div class="extras-category">
                            <div class="category-title">Cetak Foto</div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Printed 4R</div>
                                </div>
                                <span class="extra-price">Rp5.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Printed 4R" data-price="5000" aria-label="Add Printed 4R for Rp5.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Printed 10R</div>
                                </div>
                                <span class="extra-price">Rp20.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Printed 10R" data-price="20000" aria-label="Add Printed 10R for Rp20.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Printed 12RS</div>
                                </div>
                                <span class="extra-price">Rp50.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Printed 12RS" data-price="50000" aria-label="Add Printed 12RS for Rp50.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Printed 16RS</div>
                                </div>
                                <span class="extra-price">Rp100.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Printed 16RS" data-price="100000" aria-label="Add Printed 16RS for Rp100.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Printed 20RS</div>
                                </div>
                                <span class="extra-price">Rp180.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Printed 20RS" data-price="180000" aria-label="Add Printed 20RS for Rp180.000">
                            </div>
                        </div>
                        
                        <!-- Frame Foto -->
                        <div class="extras-category">
                            <div class="category-title">Frame Foto</div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Frame 10RS</div>
                                </div>
                                <span class="extra-price">Rp45.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Frame 10RS" data-price="45000" aria-label="Add Frame 10RS for Rp45.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Frame 12RS</div>
                                </div>
                                <span class="extra-price">Rp100.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Frame 12RS" data-price="100000" aria-label="Add Frame 12RS for Rp100.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Frame 16RS</div>
                                </div>
                                <span class="extra-price">Rp150.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Frame 16RS" data-price="150000" aria-label="Add Frame 16RS for Rp150.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Frame 20RS</div>
                                </div>
                                <span class="extra-price">Rp195.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Frame 20RS" data-price="195000" aria-label="Add Frame 20RS for Rp195.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Sewa Gaun</div>
                                </div>
                                <span class="extra-price">Rp200.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Sewa Gaun" data-price="200000" aria-label="Add Sewa Gaun for Rp200.000">
                            </div>
                        </div>
                        
                        <!-- Tambahan & Layanan -->
                        <div class="extras-category">
                            <div class="category-title">Tambahan & Layanan</div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Extra Person</div>
                                </div>
                                <span class="extra-price">Rp10.000 / orang</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Extra Person" data-price="10000" aria-label="Add Extra Person for Rp10.000 per person">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Extra Edit per Foto</div>
                                </div>
                                <span class="extra-price">Rp10.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Extra Edit per Foto" data-price="10000" aria-label="Add Extra Edit per Foto for Rp10.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Extra All File (Non-Edit)</div>
                                </div>
                                <span class="extra-price">Rp100.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Extra All File (Non-Edit)" data-price="100000" aria-label="Add Extra All File (Non-Edit) for Rp100.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Extra Background</div>
                                </div>
                                <span class="extra-price">Rp100.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Extra Background" data-price="100000" aria-label="Add Extra Background for Rp100.000">
                            </div>
                            <div class="extra-item">
                                <div class="extra-info">
                                    <div class="extra-name">[ ] Extra Wardrobe</div>
                                </div>
                                <span class="extra-price">Rp100.000</span>
                                <input type="checkbox" class="extra-checkbox" data-name="Extra Wardrobe" data-price="100000" aria-label="Add Extra Wardrobe for Rp100.000">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Notes Section -->
                <div class="notes-section">
                    <label for="notes" class="form-label">Keterangan tambahan bisa kamu tambahkan di bawah daftar ini:</label>
                    <textarea id="notes" name="notes" class="notes-textarea" placeholder="Tulis permintaan khusus atau catatan tambahan di sini..." aria-describedby="notes-help"></textarea>
                    <div id="notes-help" class="sr-only">Optional field for additional requests or special notes</div>
                </div>
                
                <!-- Total and Submit -->
                <div class="total-section">
                    <div class="total-price" id="totalPrice" aria-live="polite">Total : RP.0-</div>
                    <button type="submit" class="submit-btn" id="submitBtn" aria-describedby="submit-help">
                        <span class="btn-text">SUBMIT</span>
                    </button>
                    <div id="submit-help" class="sr-only">Submit your pre-wedding booking request</div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bottom Navigation Component -->
    <x-bottom-nav current-route="prewed" />
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery Images with Lazy Loading
    const galleryImages = [
        '{{ asset("images/prewed.jpg") }}',
        '{{ asset("images/family.jpg") }}',
        '{{ asset("images/bsc.jpg") }}',
        '{{ asset("images/maternity.jpg") }}',
        '{{ asset("images/wisuda.jpg") }}'
    ];
    
    // PERFECT DYNAMIC BACKGROUND SYSTEM
    const packageBackgrounds = {
        'prewed1': {
            maxBackgrounds: 2,
            availableBackgrounds: ['pure-white', 'prewed', 'family', 'maternity']
        },
        'prewed2': {
            maxBackgrounds: 3,
            availableBackgrounds: ['pure-white', 'prewed', 'family', 'maternity', 'graduation', 'baby']
        }
    };
    
    // Advanced Gallery System with Performance Optimization
    function createPerfectSeamlessGallery() {
        const leftGallery = document.getElementById('leftGallery');
        const rightGallery = document.getElementById('rightGallery');
        
        if (!leftGallery || !rightGallery) return;
        
        const viewportHeight = window.innerHeight;
        const itemHeight = 72 + 12 + 16; // Optimized spacing
        const itemsPerScreen = Math.ceil(viewportHeight / itemHeight);
        const minCycles = Math.max(8, Math.ceil(itemsPerScreen / galleryImages.length) + 6);
        
        // Clear existing content
        leftGallery.innerHTML = '';
        rightGallery.innerHTML = '';
        
        // Create seamless loop for left gallery (scrolling up)
        for (let cycle = 0; cycle < minCycles; cycle++) {
            galleryImages.forEach((img, index) => {
                const item = document.createElement('div');
                item.className = 'gallery-item';
                item.innerHTML = `<img src="${img}" alt="Gallery ${index + 1}" loading="lazy" decoding="async">`;
                leftGallery.appendChild(item);
            });
        }
        
        // Create seamless loop for right gallery (scrolling down) - reversed
        const reversedImages = [...galleryImages].reverse();
        for (let cycle = 0; cycle < minCycles; cycle++) {
            reversedImages.forEach((img, index) => {
                const item = document.createElement('div');
                item.className = 'gallery-item';
                item.innerHTML = `<img src="${img}" alt="Gallery ${index + 1}" loading="lazy" decoding="async">`;
                rightGallery.appendChild(item);
            });
        }
        
        // Set optimized animation durations
        const singleCycleItems = galleryImages.length;
        const baseSpeed = 4; // Smooth speed
        const leftDuration = singleCycleItems * baseSpeed;
        const rightDuration = singleCycleItems * baseSpeed * 1.25;
        
        leftGallery.style.setProperty('--scroll-duration', `${leftDuration}s`);
        rightGallery.style.setProperty('--scroll-duration', `${rightDuration}s`);
        
        // Set heights for seamless loop
        const singleCycleHeight = singleCycleItems * itemHeight;
        const totalHeight = singleCycleHeight * minCycles;
        
        leftGallery.style.height = `${totalHeight}px`;
        rightGallery.style.height = `${totalHeight}px`;
    }
    
    // Initialize gallery with performance monitoring
    createPerfectSeamlessGallery();
    
    // Advanced State Management
    let selectedPackage = null;
    let selectedBackgrounds = [];
    let selectedExtras = [];
    let basePrice = 0;
    let isFormSubmitting = false;
    let maxBackgrounds = 0;
    
    // DOM Elements with Error Handling
    const packageCards = document.querySelectorAll('.package-card');
    const backgroundOptions = document.querySelectorAll('.background-option');
    const extraCheckboxes = document.querySelectorAll('.extra-checkbox');
    const totalPriceElement = document.getElementById('totalPrice');
    const bookingForm = document.getElementById('bookingForm');
    const submitBtn = document.getElementById('submitBtn');
    const successMessage = document.getElementById('successMessage');
    const packageNotice = document.getElementById('packageNotice');
    const backgroundSection = document.getElementById('backgroundSection');
    const backgroundCounter = document.getElementById('backgroundCounter');
    
    // PERFECT DYNAMIC BACKGROUND SYSTEM
    function updateBackgroundAvailability(packageId) {
        const packageConfig = packageBackgrounds[packageId];
        if (!packageConfig) return;
        
        maxBackgrounds = packageConfig.maxBackgrounds;
        const availableBackgrounds = packageConfig.availableBackgrounds;
        
        // Enable background section
        backgroundSection.classList.remove('disabled');
        packageNotice.classList.add('hidden');
        
        // Update all background options
        backgroundOptions.forEach(option => {
            const backgroundId = option.dataset.background;
            
            if (availableBackgrounds.includes(backgroundId)) {
                // Enable this background
                option.classList.remove('disabled');
                option.setAttribute('tabindex', '0');
                option.setAttribute('aria-disabled', 'false');
            } else {
                // Disable this background
                option.classList.add('disabled');
                option.classList.remove('selected');
                option.setAttribute('tabindex', '-1');
                option.setAttribute('aria-disabled', 'true');
                
                // Remove from selected if it was selected
                selectedBackgrounds = selectedBackgrounds.filter(bg => bg.id !== backgroundId);
            }
        });
        
        updateBackgroundCounter();
        announceToScreenReader(`Paket ${selectedPackage.name} dipilih. Maksimal ${maxBackgrounds} background dapat dipilih.`);
    }
    
    function updateBackgroundCounter() {
        const selectedCount = selectedBackgrounds.length;
        backgroundCounter.textContent = `${selectedCount}/${maxBackgrounds} dipilih`;
        
        if (selectedCount >= maxBackgrounds) {
            backgroundCounter.classList.add('warning');
            
            // Disable unselected backgrounds when limit reached
            backgroundOptions.forEach(option => {
                if (!option.classList.contains('selected') && !option.classList.contains('disabled')) {
                    option.style.opacity = '0.3';
                    option.style.pointerEvents = 'none';
                }
            });
        } else {
            backgroundCounter.classList.remove('warning');
            
            // Re-enable available backgrounds
            backgroundOptions.forEach(option => {
                if (!option.classList.contains('disabled')) {
                    option.style.opacity = '';
                    option.style.pointerEvents = '';
                }
            });
        }
    }
    
    // Advanced Package Selection with Dynamic Backgrounds
    packageCards.forEach((card, index) => {
        card.addEventListener('click', handlePackageSelection);
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handlePackageSelection.call(card);
            }
        });
        
        // Add entrance animation delay
        card.style.animationDelay = `${0.2 + (index * 0.1)}s`;
    });
    
    function handlePackageSelection() {
        // Remove previous selections with smooth transition
        packageCards.forEach(c => {
            c.classList.remove('selected');
            c.setAttribute('aria-selected', 'false');
        });
        
        // Add selection with animation
        this.classList.add('selected');
        this.setAttribute('aria-selected', 'true');
        
        selectedPackage = {
            id: this.dataset.package,
            name: this.querySelector('.package-title').textContent,
            price: parseInt(this.dataset.price),
            maxBackgrounds: parseInt(this.dataset.backgrounds)
        };
        
        basePrice = selectedPackage.price;
        
        // Clear previous background selections
        selectedBackgrounds = [];
        backgroundOptions.forEach(option => {
            option.classList.remove('selected');
            option.setAttribute('aria-selected', 'false');
        });
        
        // Update background availability based on selected package
        updateBackgroundAvailability(selectedPackage.id);
        updateTotalPrice();
        
        // Haptic feedback for mobile
        if (navigator.vibrate) {
            navigator.vibrate([50, 30, 50]);
        }
        
        // Announce selection to screen readers
        announceToScreenReader(`Selected ${selectedPackage.name} package for ${formatPrice(selectedPackage.price)}`);
    }
    
    // Advanced Background Selection with Package Validation
    backgroundOptions.forEach((option, index) => {
        option.addEventListener('click', handleBackgroundSelection);
        option.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handleBackgroundSelection.call(option);
            }
        });
        
        // Add entrance animation delay
        option.style.animationDelay = `${0.4 + (index * 0.05)}s`;
    });
    
    function handleBackgroundSelection() {
        // Check if background is disabled
        if (this.classList.contains('disabled')) {
            showNotification('Background ini tidak tersedia untuk paket yang dipilih', 'error');
            return;
        }
        
        const isSelected = this.classList.contains('selected');
        const backgroundId = this.dataset.background;
        const backgroundName = this.dataset.name;
        
        if (isSelected) {
            // Remove selection
            this.classList.remove('selected');
            this.setAttribute('aria-selected', 'false');
            selectedBackgrounds = selectedBackgrounds.filter(bg => bg.id !== backgroundId);
            announceToScreenReader(`Removed ${backgroundName} background`);
        } else {
            // Check if we can add more backgrounds
            if (selectedBackgrounds.length >= maxBackgrounds) {
                showNotification(`Maksimal ${maxBackgrounds} background untuk paket ini`, 'warning');
                return;
            }
            
            // Add selection
            this.classList.add('selected');
            this.setAttribute('aria-selected', 'true');
            selectedBackgrounds.push({
                id: backgroundId,
                name: backgroundName
            });
            announceToScreenReader(`Selected ${backgroundName} background`);
        }
        
        updateBackgroundCounter();
        
        // Haptic feedback
        if (navigator.vibrate) {
            navigator.vibrate(30);
        }
    }
    
    // Advanced Extra Items Selection with Real-time Updates
    extraCheckboxes.forEach((checkbox, index) => {
        checkbox.addEventListener('change', handleExtraSelection);
        
        // Add entrance animation delay
        checkbox.closest('.extra-item').style.animationDelay = `${0.6 + (index * 0.02)}s`;
    });
    
    function handleExtraSelection() {
        const extraItem = {
            name: this.dataset.name,
            price: parseInt(this.dataset.price)
        };
        
        if (this.checked) {
            selectedExtras.push(extraItem);
            announceToScreenReader(`Added ${extraItem.name} for ${formatPrice(extraItem.price)}`);
        } else {
            selectedExtras = selectedExtras.filter(item => item.name !== extraItem.name);
            announceToScreenReader(`Removed ${extraItem.name}`);
        }
        
        updateTotalPrice();
        
        // Visual feedback
        this.closest('.extra-item').style.transform = 'scale(1.02)';
        setTimeout(() => {
            this.closest('.extra-item').style.transform = '';
        }, 150);
    }
    
    // Advanced Price Update with Animation
    function updateTotalPrice() {
        const extrasTotal = selectedExtras.reduce((sum, item) => sum + item.price, 0);
        const total = basePrice + extrasTotal;
        
        // Add updating animation
        totalPriceElement.classList.add('updating');
        setTimeout(() => {
            totalPriceElement.classList.remove('updating');
        }, 300);
        
        totalPriceElement.textContent = `Total : ${formatPrice(total)}`;
        totalPriceElement.setAttribute('aria-label', `Total price: ${formatPrice(total)}`);
    }
    
    // Advanced Form Validation with Real-time Feedback
    const formInputs = document.querySelectorAll('.form-input, .form-select, .notes-textarea');
    formInputs.forEach(input => {
        input.addEventListener('blur', validateField);
        input.addEventListener('input', clearFieldError);
    });
    
    function validateField(e) {
        const field = e.target;
        const fieldName = field.name;
        const value = field.value.trim();
        const errorElement = document.getElementById(`${fieldName}-error`);
        
        let errorMessage = '';
        
        if (field.hasAttribute('required') && !value) {
            errorMessage = 'Field ini wajib diisi';
        } else if (fieldName === 'phone' && value && !isValidPhone(value)) {
            errorMessage = 'Nomor WhatsApp tidak valid';
        } else if (fieldName === 'date' && value && new Date(value) < new Date().setHours(0,0,0,0)) {
            errorMessage = 'Tanggal tidak boleh di masa lalu';
        }
        
        if (errorMessage && errorElement) {
            showFieldError(field, errorMessage);
        } else if (errorElement) {
            clearFieldError({ target: field });
        }
    }
    
    function showFieldError(field, message) {
        const errorElement = document.getElementById(`${field.name}-error`);
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.color = '#ef4444';
            errorElement.style.fontSize = '0.75rem';
            errorElement.style.marginTop = '0.25rem';
            field.style.borderColor = '#ef4444';
            field.setAttribute('aria-invalid', 'true');
        }
    }
    
    function clearFieldError(e) {
        const field = e.target;
        const errorElement = document.getElementById(`${field.name}-error`);
        if (errorElement) {
            errorElement.textContent = '';
            field.style.borderColor = '';
            field.setAttribute('aria-invalid', 'false');
        }
    }
    
    // Advanced Form Submission with Loading States
    bookingForm.addEventListener('submit', handleFormSubmission);
    
    async function handleFormSubmission(e) {
        e.preventDefault();
        
        if (isFormSubmitting) return;
        
        // Validate package selection
        if (!selectedPackage) {
            showNotification('Silakan pilih paket terlebih dahulu', 'error');
            packageCards[0].focus();
            return;
        }
        
        // Validate background selection
        if (selectedBackgrounds.length === 0) {
            showNotification('Silakan pilih minimal 1 background', 'error');
            backgroundSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        
        // Validate form fields
        let hasErrors = false;
        formInputs.forEach(input => {
            validateField({ target: input });
            if (input.getAttribute('aria-invalid') === 'true') {
                hasErrors = true;
            }
        });
        
        if (hasErrors) {
            showNotification('Mohon perbaiki kesalahan pada form', 'error');
            return;
        }
        
        // Start submission process
        isFormSubmitting = true;
        setSubmitButtonLoading(true);
        
        try {
            await simulateFormSubmission();
            await sendWhatsAppMessage();
            showSuccessMessage();
            resetForm();
        } catch (error) {
            showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
            console.error('Form submission error:', error);
        } finally {
            isFormSubmitting = false;
            setSubmitButtonLoading(false);
        }
    }
    
    function setSubmitButtonLoading(loading) {
        const btnText = submitBtn.querySelector('.btn-text');
        
        if (loading) {
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            btnText.textContent = 'SENDING...';
            submitBtn.setAttribute('aria-busy', 'true');
        } else {
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            btnText.textContent = 'SUBMIT';
            submitBtn.setAttribute('aria-busy', 'false');
        }
    }
    
    async function simulateFormSubmission() {
        return new Promise(resolve => setTimeout(resolve, 2000));
    }
    
    async function sendWhatsAppMessage() {
        const formData = new FormData(bookingForm);
        const message = generateWhatsAppMessage(formData);
        const whatsappUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(message)}`;
        
        // Open WhatsApp in new tab
        window.open(whatsappUrl, '_blank');
    }
    
    function generateWhatsAppMessage(formData) {
        const timeNames = {
            'sunrise': 'Sunrise (05:30 - 07:30)',
            'morning': 'Morning (08:00 - 10:00)',
            'afternoon': 'Afternoon (15:00 - 17:00)',
            'golden-hour': 'Golden Hour (17:30 - 19:00)'
        };
        
        const backgroundNames = selectedBackgrounds.map(bg => bg.name).join(', ') || 'Belum dipilih';
        const extrasText = selectedExtras.length > 0 
            ? selectedExtras.map(item => `• ${item.name} - ${formatPrice(item.price)}`).join('\n')
            : 'Tidak ada';
        
        const extrasTotal = selectedExtras.reduce((sum, item) => sum + item.price, 0);
        const totalPrice = basePrice + extrasTotal;
        
        return `🌹 *BOOKING PRE-WEDDING SESSION* 🌹

👤 *Nama Kontak:* ${formData.get('contactName')}
📱 *WhatsApp:* ${formData.get('phone')}

📦 *Paket:* ${selectedPackage.name} - ${formatPrice(basePrice)}
🎨 *Background:* ${backgroundNames} (${selectedBackgrounds.length}/${maxBackgrounds})

📅 *Tanggal:* ${formData.get('date')}
⏰ *Waktu:* ${timeNames[formData.get('time')]}

✨ *Extra Items:*
${extrasText}

💌 *Catatan Tambahan:*
${formData.get('notes') || 'Tidak ada'}

💰 *Total Harga:* ${formatPrice(totalPrice)}

---
Terima kasih telah memilih Peace Picture Studio! Kami akan segera menghubungi Anda untuk konfirmasi detail lebih lanjut. 💕`;
    }
    
    function showSuccessMessage() {
        successMessage.classList.add('show');
        successMessage.focus();
        announceToScreenReader('Booking berhasil dikirim! Kami akan menghubungi Anda segera.');
        
        setTimeout(() => {
            successMessage.classList.remove('show');
        }, 8000);
    }
    
    function resetForm() {
        setTimeout(() => {
            bookingForm.reset();
            packageCards.forEach(c => {
                c.classList.remove('selected');
                c.setAttribute('aria-selected', 'false');
            });
            backgroundOptions.forEach(o => {
                o.classList.remove('selected', 'disabled');
                o.setAttribute('aria-selected', 'false');
                o.style.opacity = '';
                o.style.pointerEvents = '';
            });
            extraCheckboxes.forEach(c => c.checked = false);
            
            selectedPackage = null;
            selectedBackgrounds = [];
            selectedExtras = [];
            basePrice = 0;
            maxBackgrounds = 0;
            
            // Reset background section
            backgroundSection.classList.add('disabled');
            packageNotice.classList.remove('hidden');
            backgroundCounter.textContent = '0/0 dipilih';
            backgroundCounter.classList.remove('warning');
            
            updateTotalPrice();
        }, 3000);
    }
    
    // Utility Functions
    function formatPrice(price) {
        return `RP.${price.toLocaleString('id-ID')}-`;
    }
    
    function isValidPhone(phone) {
        return /^[0-9]{10,15}$/.test(phone.replace(/\D/g, ''));
    }
    
    function announceToScreenReader(message) {
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', 'polite');
        announcement.setAttribute('aria-atomic', 'true');
        announcement.className = 'sr-only';
        announcement.textContent = message;
        document.body.appendChild(announcement);
        
        setTimeout(() => {
            document.body.removeChild(announcement);
        }, 1000);
    }
    
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        
        const bgColor = {
            'error': 'rgba(239, 68, 68, 0.9)',
            'warning': 'rgba(245, 158, 11, 0.9)',
            'info': 'rgba(59, 130, 246, 0.9)'
        };
        
        notification.style.cssText = `
            position: fixed;
            top: 2rem;
            right: 2rem;
            background: ${bgColor[type] || bgColor.info};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            backdrop-filter: blur(10px);
            z-index: 1000;
            animation: slideInRight 0.3s ease-out;
            font-weight: 500;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease-in forwards';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 4000);
    }
    
    // Advanced Keyboard Navigation
    document.addEventListener('keydown', handleKeyboardNavigation);
    
    function handleKeyboardNavigation(e) {
        if (e.target.matches('input, textarea, select')) return;
        
        switch(e.key) {
            case '1':
                if (packageCards[0]) {
                    packageCards[0].click();
                    packageCards[0].focus();
                }
                break;
            case '2':
                if (packageCards[1]) {
                    packageCards[1].click();
                    packageCards[1].focus();
                }
                break;
            case 'Escape':
                if (document.activeElement) {
                    document.activeElement.blur();
                }
                break;
        }
    }
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('date');
    if (dateInput) {
        dateInput.setAttribute('min', today);
    }
    
    // Advanced Performance Optimizations
    function optimizePerformance() {
        const isMobile = window.innerWidth < 1280;
        const galleries = document.querySelectorAll('.gallery-scroll');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        
        if (isMobile || prefersReducedMotion) {
            galleries.forEach(gallery => {
                gallery.style.animationPlayState = 'paused';
            });
        } else {
            galleries.forEach(gallery => {
                gallery.style.animationPlayState = 'running';
            });
        }
    }
    
    // Intersection Observer for Performance
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.willChange = 'transform, opacity';
                } else {
                    entry.target.style.willChange = 'auto';
                }
            });
        }, { threshold: 0.1 });
        
        // Observe animated elements
        [...packageCards, ...backgroundOptions, ...extraCheckboxes].forEach(el => {
            observer.observe(el);
        });
    }
    
    // Responsive optimizations
    optimizePerformance();
    window.addEventListener('resize', debounce(() => {
        optimizePerformance();
        setTimeout(createPerfectSeamlessGallery, 100);
    }, 250));
    
    // Debounce utility
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Initialize everything
    updateTotalPrice();
    
    // Add CSS for notifications and screen reader support
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        
        .error-message {
            display: block;
            min-height: 1rem;
        }
    `;
    document.head.appendChild(style);
    
    console.log('🎉 Perfect Dynamic Background System Initialized Successfully!');
});
</script>
@endpush
