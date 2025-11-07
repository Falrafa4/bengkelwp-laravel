@extends('layouts.auth')

@section('title', 'Daftar - Bengkel Wahyu Putra')

@section('styles')
    <link rel="stylesheet" href="{{ asset('style/auth/daftar.css') }}">
@endsection

@section('content')
    <form action="index.php" method="post" id="formDaftar">
        <h2>Daftar Akun</h2>
        <p>Silahkan daftar akun Bengkel Wahyu Putra Anda</p>
        <em id="validate" class="error"></em>
        @isset($pesan)
            @php
                echo $pesan;
            @endphp
        @endisset

        <input type="text" name="nama" id="nama" placeholder="Nama Lengkap" autofocus required><br>
        <input type="email" name="email" id="email" placeholder="Alamat Email" required>

        <input type="tel" name="telp" id="telp" placeholder="Nomor Telepon" required>

        <label for="jenis_akun" class="label">Jenis Akun: </label>
        <select name="jenis_akun" id="jenis_akun" onchange="inputPT()">
            <option value="Pribadi">Pribadi</option>
            <option value="Perusahaan">Perusahaan</option>
        </select>

        <div class="input-box" id="perusahaan" style="display: none;">
            <input type="text" name="nama_perusahaan" id="nama_perusahaan" placeholder="Nama Perusahaan">
        </div>

        <div class="input-box">
            <span><i class="fas fa-eye-slash" onclick="openPass(this)"></i></span>
            <input type="password" minlength="6" name="pass" id="pass" placeholder="Buat Password" required>
        </div>

        <div class="input-box">
            <span><i class="fas fa-eye-slash" onclick="openPass(this)"></i></span>
            <input type="password" minlength="6" name="ulangi_pass" id="ulangi_pass" placeholder="Ulangi Password" required>
        </div>
        <p class="msgPass" style="font-size: 14px; margin: 0px 0px 10px 0px; font-style: italic;"></p>


        <button type="submit" name="daftar" id="btnDaftar">Daftar</button>
        <p style="font-size: 14px; text-align: center; color: black; margin: 20px 0px 0px 0px">Sudah punya akun? <a
                href="{{ route('auth.login') }}">Login di sini!</a></p>
    </form>
@endsection

@section('scripts')
    <script>
        //Script For Validate Form DAFTAR
        let form = document.getElementById('formDaftar')
        let nama = document.getElementById('nama');
        let email = document.getElementById('email');
        let tgl_lahir = document.getElementById('tgl_lahir');
        let telp = document.getElementById('telp');
        let username = document.getElementById('username');
        let validate = document.getElementById('validate');

        let pass = document.getElementById('pass');
        let ulangi_pass = document.getElementById('ulangi_pass');
        let msgPass = document.querySelector('.msgPass');

        document.getElementById("btnDaftar").addEventListener("click", function () {
            if (nama.value === "" || email.value === "" || tgl_lahir.value === "" || telp.value === "" || username
                .value === "" || pass.value === "" || ulangi_pass.value === "") {
                event.preventDefault();
                validate.innerHTML = "Data masih ada yang kosong. Harap diisi!";
                location.href = "#";
            } else {
                validate.innerHTML = "";
            }
        })

        formDaftar.addEventListener("submit", function () {
            if (ulangi_pass.value === "") {
                msgPass.innerHTML = "";
                event.preventDefault();
            } else if (ulangi_pass.value === pass.value) {
                msgPass.innerHTML = "Password Cocok!"
                msgPass.style.color = "green";
            } else {
                msgPass.innerHTML = "Password Tidak Cocok. Harap Coba Lagi."
                msgPass.style.color = "red";
                event.preventDefault();
            }
        })

        ulangi_pass.addEventListener("input", function () {
            if (ulangi_pass.value === "") {
                msgPass.innerHTML = "";
            } else if (ulangi_pass.value === pass.value) {
                msgPass.innerHTML = "Password Cocok!"
                msgPass.style.color = "green";
            } else {
                msgPass.innerHTML = "Password Tidak Cocok. Harap Coba Lagi."
                msgPass.style.color = "red";
            }
        })
    </script>
@endsection