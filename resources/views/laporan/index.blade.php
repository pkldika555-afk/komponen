@extends('layouts.app')

@section('content')
<div class="p-8">
    <h1 class="text-2xl font-bold mb-6">Laporan Mutasi Barang</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 text-left">Tanggal</th>
                    <th class="p-3 text-left">Komponen</th>
                    <th class="p-3 text-left">Asal</th>
                    <th class="p-3 text-left">Tujuan</th>
                    <th class="p-3 text-left">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mutasi as $m)
                <tr class="border-b">
                    <td class="p-3">{{ $m->tanggal }}</td>
                    <td class="p-3">{{ $m->komponen->nama_komponen }}</td>
                    <td class="p-3">{{ $m->departemenAsal->nama_departemen }}</td>
                    <td class="p-3">{{ $m->departemenTujuan->nama_departemen }}</td>
                    <td class="p-3">{{ $m->jumlah }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection