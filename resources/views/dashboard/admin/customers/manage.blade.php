@extends('layouts.dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style/dashboard/kelola.css') }}">
@endsection

@section('content')
    <section class="content">
         @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                <ul>
                    @foreach ($errors->all() as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ isset($customerDetail) ? route('admin.customers.update', ['id' => $customerDetail->customer_id]) : route('admin.customers.create') }}" method="POST">
            @csrf
            @if (isset($customerDetail))
                @method('put')
            @endif
            <h1>
                {{ isset($customerDetail) ? "Edit Data Pelanggan" : "Tambah Data Pelanggan"  }}
            </h1>
            <hr>
            <span style="color: red; font-style:italic;">{{ $pesan ?? '' }}</span>

            <input type="hidden" value="{{ $customerDetail->customer_id ?? '' }}" name="id_pelanggan">
            <div class="input-box">
                <label for="nama">Nama Pelanggan </label>
                <input type="text" name="customer_name" id="nama" placeholder="Ex: Rafa Asad" value="{{ old('customer_name', $customerDetail->customer_name ?? '') }}" required>
            </div>
            <div class="input-box">
                <label for="email">Email </label>
                <input type="email" name="email" id="email" placeholder="Ex: user@gmail.com" value="{{ old('email', $customerDetail->email ?? '') }}" required>
            </div>
            <div class="input-box">
                <label for="pass_user">{{ isset($customerDetail) ? "Change Password (Optional)" : "New Password" }}</label>
                <span><i class="fas fa-eye-slash" id="eye" onclick="openPass(eye)"></i></span>
                <input type="password" name="password" id="pass_user" {{ isset($customerDetail) ? "" : "required" }}>
            </div>
            <div class="input-box">
                <label for="notelp">No. Telepon </label>
                <input type="text" name="phone" id="notelp" placeholder="Ex: 081122334455" value="{{ old('phone', $customerDetail->phone ?? '') }}" required>
            </div>
            <div class="input-box">
                <label for="account_type">Jenis Akun </label>
                <select name="account_type" id="account_type" onchange="inputPT()" required>
                    <option value="Pribadi" {{ isset($customerDetail) && $customerDetail->account_type == "Pribadi" ? "selected" : "" }}>Pribadi</option>
                    <option value="Perusahaan" {{ isset($customerDetail) && $customerDetail->account_type == "Perusahaan" ? "selected" : "" }}>Perusahaan</option>
                </select>
            </div>
            <div class="input-box" id="perusahaan" style="display: none;">
                <label for="company_name">Nama Perusahaan</label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $customerDetail->company_name ?? '') }}" required disabled>
            </div>
            <div class="input-box">
                <label for="role">Role </label>
                <select name="role" id="role" required>
                    <option value="User" {{ isset($customerDetail) && $customerDetail->role == "User" ? "selected" : "" }}>User</option>
                    <option value="Admin" {{ isset($customerDetail) && $customerDetail->role == "Admin" ? "selected" : "" }}>Admin</option>
                </select>
            </div>
            @if(isset($customerDetail))
                <button type="submit" name="aksi" value="edit" class="btn-kelola update">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>
            @else
                <button type="submit" name="aksi" value="add" class="btn-kelola update">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Tambahkan
                </button>
            @endif
            <a href="{{ route('admin.customers') }}" class="btn-kelola back">
                <i class="fas fa-reply"></i>
                Batal
            </a>
        </form>
    </section>
@endsection

@section('scripts')
<script>
    const jenis = document.getElementById('account_type').value;
    const perusahaan = document.getElementById('perusahaan');

    if (jenis === 'Perusahaan') {
        perusahaan.style.display = 'flex';
        document.getElementById('company_name').removeAttribute('disabled');
    }
</script>
@endsection