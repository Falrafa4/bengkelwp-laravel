@extends('layouts.main')

@section('title', 'Login - Bengkel Wahyu Putra')

@section('styles')
<link rel="stylesheet" href="{{ asset('style/auth/login.css') }}">
@endsection

@section('content')
<form action="index.php" method="post">
    <h2>Selamat Datang!</h2>
    <p style="margin: 20px 0px 10px 0px">Masuk ke akun Anda untuk melanjutkan pemesanan.</p>
    <em>@isset($pesan)
        @php
            echo $pesan;
        @endphp
    @endisset</em>

    <div class="input-box">
        <span><i class="fas fa-envelope"></i></span>
        <input type="email" name="email" id="email" placeholder="Email" required autocomplete="off" autofocus><br>
    </div>
    <div class="input-box">
        <span><i class="fas fa-eye-slash" id="eye" onclick="openPass(this)"></i></span>
        <input type="password" name="pass_user" id="pass_user" placeholder="Password" required><br>
    </div>

    <a href="../forgot_password/" class="forgot-pass">Lupa Password?</a>
    <button type="submit" name="masuk">Masuk</button>
    <p style="font-size: 14px; text-align: center; margin: 20px 0px 0px 0px">Belum punya akun? <a href="{{ route('auth.register') }}">Daftar di sini!</a></p>
</form>
@endsection