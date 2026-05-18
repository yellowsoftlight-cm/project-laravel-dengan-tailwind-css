@extends('layouts.app')

@section('title', 'Reports')

@section('content')

<div class="bg-white rounded-xl shadow p-8 fade-in">

    <h1 class="text-3xl font-bold text-gray-800 mb-2">
        Laporan Aktivitas
    </h1>

    <p class="text-gray-600 mb-8">
        Berikut ini adalah data aktivitas pada website saya.
    </p>

    <table class="w-full border-collapse">

        <thead>
            <tr class="border-b">
                <th class="text-left py-3 text-gray-700">No</th>
                <th class="text-left py-3 text-gray-700">Aktivitas</th>
                <th class="text-left py-3 text-gray-700">Jumlah</th>
            </tr>
        </thead>

        <tbody>

            <tr class="border-b">
                <td class="py-4">1</td>
                <td class="py-4">Pengunjung Website</td>
                <td class="py-4">120</td>
            </tr>

            <tr class="border-b">
                <td class="py-4">2</td>
                <td class="py-4">Project Selesai</td>
                <td class="py-4">8</td>
            </tr>

            <tr class="border-b">
                <td class="py-4">3</td>
                <td class="py-4">Tugas Aktif</td>
                <td class="py-4">15</td>
            </tr>

            <tr>
                <td class="py-4">4</td>
                <td class="py-4">Pesan Masuk</td>
                <td class="py-4">27</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection