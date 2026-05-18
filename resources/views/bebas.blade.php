@extends('layouts.app')

@section('title', 'Bebas Bunga')

@push('styles')
<style>
    .music-section {
        background: var(--white);
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        animation: fadeInUp 0.7s ease;
    }

    .music-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .music-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 10px;
    }

    .music-header p {
        color: #7f8c8d;
        font-size: 1rem;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
        border-radius: 12px;
    }

    th {
        background: var(--primary);
        color: white;
        padding: 16px;
        text-align: left;
        font-size: 0.95rem;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #eee;
        color: var(--text);
    }

    tr:hover td {
        background: #f8f9ff;
        transition: 0.3s;
    }

    tr:last-child td {
        border-bottom: none;
    }

</style>
@endpush

@section('content')

<div class="music-section fade-in">

    <div class="music-header">
        <h1>Daftar Lagu Favorit Saya</h1>
        <p>
            Berikut beberapa lagu favorit yang sering saya dengarkan setiap hari
        </p>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Lagu</th>
            <th>Penyanyi</th>
            <th>Genre</th>
        </tr>

        <tr>
            <td>1</td>
            <td>Masa Ini, Nanti dan Masa Indah Lainnya</td>
            <td>Nuca</td>
            <td><span class="genre-badge">Pop</span></td>
        </tr>

        <tr>
            <td>2</td>
            <td>Bicara</td>
            <td>The Overtunes - ft. Monita Tahalea</td>
            <td><span class="genre-badge">Pop</span></td>
        </tr>

        <tr>
            <td>3</td>
            <td>Multo</td>
            <td>Cup Of Joe</td>
            <td><span class="genre-badge">Pop</span></td>
        </tr>

        <tr>
            <td>4</td>
            <td>1000x</td>
            <td>Ghea Indrawari</td>
            <td><span class="genre-badge">Pop</span></td>
        </tr>

        <tr>
            <td>5</td>
            <td>Kaktus</td>
            <td>Suara Kayu</td>
            <td><span class="genre-badge">Pop</span></td>
        </tr>
    </table>

</div>

@endsection