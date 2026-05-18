@extends('layouts.app')

@section('title', 'About Bunga')

@push('styles')
<style>
    /* ===== Header Profil ===== */
    .profile-header {
        background: linear-gradient(135deg, var(--dark) 0%, #1a252f 100%);
        border-radius: 16px;
        padding: 50px;
        color: var(--white);
        display: flex;
        align-items: center;
        gap: 50px;
        margin-bottom: 40px;
        animation: fadeInUp 0.7s ease;
    }

    .profile-photo {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--accent);
        box-shadow: 0 0 0 5px rgba(243,156,18,0.3);
        flex-shrink: 0;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
    }

    .profile-info h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        margin-bottom: 8px;
    }

    .profile-info .tagline {
        color: var(--accent);
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 16px;
        display: block;
    }

    .profile-info p {
        color: #bdc3c7;
        line-height: 1.7;
        font-size: 0.95rem;
        max-width: 500px;
    }

    /* ===== grid konten ===== */
    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .about-card {
        background: var(--white);
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        animation: fadeInUp 0.7s ease forwards;
    }

    .about-card:nth-child(2) { animation-delay: 0.2s; opacity: 0; }

    .about-card h2 {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        color: var(--dark);
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 3px solid var(--primary);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ===== tabel inpo pribadi saya ===== */
    .info-table { width: 100%; border-collapse: collapse; }

    .info-table tr:not(:last-child) td {
        border-bottom: 1px solid #f0f0f0;
    }

    .info-table td {
        padding: 10px 0;
        font-size: 0.92rem;
    }

    .info-table td:first-child {
        color: #7f8c8d;
        font-weight: 700;
        width: 40%;
    }

    .info-table td:last-child {
        color: var(--dark);
        font-weight: 400;
    }

    /* ===== daftar hobi saya ===== */
    .hobby-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .hobby-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--light);
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.92rem;
        color: var(--text);
        transition: background 0.2s;
    }

    .hobby-list li:hover { background: #f0e6e6; }

    .hobby-list li .emoji {
        font-size: 1.3rem;
        width: 28px;
        text-align: center;
    }


    @keyframes fillBar {
        to { width: var(--target); }
    }

</style>
@endpush

@section('content')

{{-- ===== PROFIL HEADER ===== --}}
<div class="profile-header fade-in">
    <div class="profile-info">
        <h1>Bunga Pratisha</h1>
        <span class="tagline">Mahasiswa Teknologi Rakayasa Perangkat Lunak</span>
        <p>
            Saya adalah seorang anak yang cantik, baik, manis, rajin menabung, rajin belajar, bijaksana, rendah hati, suka menolong, berjiwa lemah lembut, tidak pernah toxic dan sangat baik hati seperti bidadari.
        </p>
    </div>
</div>

{{-- ===== GRID KONTEN ===== --}}
<div class="about-grid">

    {{-- INFO PRIBADI --}}
    <div class="about-card fade-in">
        <h2>Informasi Pribadi</h2>
        <table class="info-table">
            <tr>
                <td>Nama Lengkap</td>
                <td>Bunga Pratisha</td>
            </tr>
            <tr>
                <td>Tempat, Tgl Lahir</td>
                <td>Belinyu, 1 Desember 2006</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>Perempuan</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>Air Ruay, Kota Sungailiat</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>bunga@gmail.com</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>Mahasiswa Aktif Polman Babel</td>
            </tr>
        </table>
    </div>

    {{-- HOBI --}}
    <div class="about-card">
        <h2>Hobi & Minat</h2>
        <ul class="hobby-list">
            <li> Menyanyi</li>
            <li> Melukis</li>
            <li> Membaca Buku &amp; Novel</li>
            <li> Menulis</li>
            <li> Mendengarkan Musik</li>
        </ul>
    </div>

</div>


</div>

@endsection
