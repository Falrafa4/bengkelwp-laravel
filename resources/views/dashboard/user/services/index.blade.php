@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style/dashboard/admin.css') }}">
@endsection

@section('content')
    <div class="container-crud">
        <section class="daftar-crud">
            <h1>Daftar Layanan</h1>
            <hr>

            @if (session('success'))
                <div class="success-update">
                    <em>{{ session('success') }}</em>
                    <i class="fas fa-close" onclick="closeAlert()"></i>
                </div>
            @endif

            <table class="table-crud">
                <tr>
                    <th>ID Service</th>
                    <th>Nama Service</th>
                    <th style="width: 500px;">Gambar Jasa</th>
                    <th >Aksi</th>
                </tr>

                @foreach($services as $service)
                <tr>
                    <td style="text-align: center;">{{ $service->service_id }}</td>
                    <td>{{ $service->name }}</td>
                    <td><img src="" alt="Gambar {{ $service->name }}" style="width: 100%;"></td>
                    <td class="action" style="text-align: center;">
                        <a href="kelola/?ubah={{ $service->service_id }}" class="btn edit"><i class="fas fa-pen-to-square"></i> Edit</a>
                    </td>
                </tr>
                @endforeach
                
                @if($services->isEmpty())
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px 0px; font-style: italic;">Belum ada data</td>
                    </tr>
                @endif
            </table>
        </section>
    </div>
@endsection

