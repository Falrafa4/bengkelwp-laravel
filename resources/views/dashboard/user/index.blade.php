@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style/dashboard/admin.css') }}">
@endsection

@section('content')
    <div class="utama admin">
        <section class="welcome">
            <h1>Dashboard Admin</h1>
            <hr>
            <h3>Selamat Datang, NAMA_ADMIN_DARI_DB</h3>
            <p style="font-style: italic;">Halaman ini diperuntukkan khusus bagi administrator. Jika Anda bukan administrator, akses Anda tidak diizinkan.</p><br>
        </section>
        <section class="informasi">
            <table>
                <tr>
                    <td><h1>Informasi</h1></td>
                </tr>
                <tr>
                    <td class="info">Nama Admin</td>
                    <td>:</td>
                    <td class="data">NAMA_ADMIN_DARI_DB</td>
                </tr>
                <tr>
                    <td class="info">Jumlah Admin</td>
                    <td>:</td>
                    <td class="data">{{ $adminCount }}</td>
                </tr>
                <tr>
                    <td class="info">Jumlah Pelanggan</td>
                    <td>:</td>
                    <td class="data">{{ $customerCount }}</td>
                </tr>
                <tr>
                    <td class="info">Banyak Pesanan</td>
                    <td>:</td>
                    <td class="data">{{ $orderCount }}</td>
                </tr>
            </table>
        </section>
        <section class="notif">
            <h1>Notifikasi</h1><hr>
            @foreach ($notif as $row)
                @if ($row->status == 'Menunggu Penawaran')
                    <p class="notif-text">  [{{ $row->order_date }}] - Pesanan <strong>{{ $row->order_number }}</strong> Menunggu Surat Penawaran</p>
                @else
                    <p class="notif-text" style="background-color: #70abff;">  [{{ $row->order_date }}] - Pesanan <strong>{{ $row->order_number }}</strong> Negosiasi</p>
                @endif
            @endforeach
        </section>
    </div>
@endsection