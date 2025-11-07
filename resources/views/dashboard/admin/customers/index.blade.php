@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style/dashboard/admin.css') }}">
@endsection

@section('content')
    <div class="utama">
        <section class="daftar-crud">
            <h1>Data Pelanggan</h1>
            <hr>
            <a href="{{ route('admin.customers.create') }}" class="btn-add"><i class="fas fa-plus"></i> Tambah Data</a>

            @if (session('success'))
                <div class="success-update">
                    <em>{{ session('success') }}</em>
                    <i class="fas fa-close" onclick="closeAlert()"></i>
                </div>
            @endif

            <div class="container-card">
                @foreach ($customers as $result)
                    <div class="card">
                        <h2>{{ $result->customer_name }}</h2>
                        <p><i class="fas fa-phone fa-sm"></i> {{ $result->phone }}</p>
                        <p><i class="fas fa-envelope fa-sm"></i> {{ $result->email }}</p>
                        @if($result->account_type == 'Perusahaan')
                            <p><i class="fas fa-industry fa-sm"></i> {{ $result->company_name }}</p>
                        @endif
                        <em class="role {{ $result->role }}">{{ $result->role }}</em>
                        <em class="type {{ $result->account_type }}">{{ $result->account_type }}</em>
                        
                        @if ($result->role == 'Admin')
                            <p class="info-admin">
                                <em>*Akun ini adalah administrator, tidak bisa diedit.</em>
                            </p>
                        @else
                            <div class="action-btn">
                                <a
                                    href="{{ route('admin.customers.edit', ['id' => $result->customer_id]) }}"
                                    class="btn edit"
                                    onclick="">
                                    <i class="fas fa-pen-to-square"></i> Edit
                                </a>
                                <a
                                    href="./?hapus={{ $result->customer_id }}"
                                    class="btn hapus"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data pelanggan ini?')"
                                    data-role="{{ $result->role }}"
                                    data-id="{{ $result->customer_id }}">
                                    <i class="fas fa-trash"></i> Hapus</a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection