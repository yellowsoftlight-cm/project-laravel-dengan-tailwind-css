@extends('layouts.app')

@section('title', 'Home Bunga')

@push('styles')
<style>

    .hero {
        background: linear-gradient(135deg, var(--dark) 0%, #1a252f 100%);
        border-radius: 16px;
        padding: 70px 60px;
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 40px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '🌸';
        position: absolute;
        font-size: 200px;
        right: -20px;
        top: -20px;
        opacity: 0.08;
    }

    .hero-text { max-width: 600px; }

    .hero-text .greeting {
        font-size: 0.9rem;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 700;
        margin-bottom: 16px;
        display: block;
    }

    .hero-text h1 {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .hero-text h1 span {
        color: var(--accent);
    }

    .hero-text p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #bdc3c7;
        margin-bottom: 30px;
    }

    /* Fitur Kartu */
        .features {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin-bottom: 40px;
        flex-wrap: wrap;
    }

        .feature-card {
        background: var(--white);
        border-radius: 12px;
        padding: 30px 24px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        border-top: 4px solid var(--primary);
        transition: transform 0.3s, box-shadow 0.3s;
        animation: fadeInUp 0.7s ease forwards;
        width: 320px;
    }

    .feature-card:nth-child(2) { animation-delay: 0.15s; opacity: 0; }
    .feature-card:nth-child(3) { animation-delay: 0.30s; opacity: 0; }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .feature-card .icon {
        font-size: 2.5rem;
        margin-bottom: 14px;
        display: block;
    }

    .feature-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.2rem;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .feature-card p {
        font-size: 0.9rem;
        color: #7f8c8d;
        line-height: 1.6;
    }

    .welcome-section {
        background: var(--white);
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border-left: 5px solid var(--accent);
    }

    .welcome-section h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--dark);
        margin-bottom: 16px;
    }

    .welcome-section p {
        color: var(--text);
        line-height: 1.8;
        font-size: 1rem;
        margin-bottom: 12px;
    }
</style>
@endpush

@section('content')

{{-- ===== HERO ===== --}}
<div class="hero fade-in">
    <div class="hero-text">
        <span class="greeting">Selamat Datang di</span>
        <h1>Halo Guys, Nama Saya <span>Bunga Cakeps!</span></h1>
        <p>
            Selamat datang di website saya semuanya. Didalam website ini saya menjabarkan beberapa hal seputar profil singkat saya, hobi saya, dan kesukaan saya.
        </p>
        <a href="{{ route('about') }}" class="btn">Kata orang, tak kenal maka tak sayang. Yuk kita kenalan! →</a>
    </div>
</div>

{{-- ===== KARTU FITUR ===== --}}
<div class="features">
    <div class="feature-card fade-in">
        <h3>Tentang Saya</h3>
        <p>Pelajari lebih lanjut tentang siapa saya, latar belakang, dan perjalanan hidup saya.</p>
    </div>
    <div class="feature-card">
        <h3>Hobi & Keahlian</h3>
        <p>Temukan apa yang saya sukai dan keahlian yang telah saya kembangkan selama ini.</p>
    </div>
</div>

{{-- ===== SAMBUTAN ===== --}}
<div class="welcome-section fade-in">
    <h2>Deskripsi Singkat Diri</h2>
    <p>
        Nama saya <strong>Bunga</strong>, seorang mahasiswa yang sedang menempuh pendidikan
        di bidang teknologi rakayasa perangkat lunak. Saya merupakan mahasiswa aktif Politeknik Manufaktur Negeri Bangka Belitung.
    </p>
    <p>
        Website ini saya buat sebagai bentuk pengenalan diri sekaligus sebagai portofolio digital saya.
        Semoga kita bisa kenal lebih dekat ya!
    </p>
</div>

@endsection
