@extends('layouts.main')

@section('title', 'Gallery - Bengkel Wahyu Putra')

@section('styles')
<link rel="stylesheet" href="{{ asset('style/pages/gallery.css') }}">
@endsection

@section('header')
<h1>GALLERY KAMI</h1>
<hr>
<p>Berikut ini adalah galeri dari bengkel kami. Temukan hasil kerja terbaik dari kami untuk Anda.</p>
@endsection

@section('content')
<div class="full-img" id="fullImgBox">
    <img src="{{ asset('img/machineh-1.jpg') }}" alt="mesin1" id="fullImg">
    <i class="fa-solid fa-xmark" onclick="closeFullImg()"></i>
</div>
<div class="gallery">
    <img src="{{ asset('img/machineh-1.jpg') }}" alt="mesin1" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/machineh-2.jpg') }}" alt="mesin2" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/machineh-3.jpg') }}" alt="mesin3" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/machineh-4.jpg') }}" alt="mesin4" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/logo-emboss-product.jpg') }}" alt="logo-emboss" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/product-1.jpg') }}" alt="product1" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/product-2.jpg') }}" alt="product2" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/product-3.jpg') }}" alt="product3" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/bengkel-2.jpg') }}" alt="bengkel1" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/bengkel-5.jpg') }}" alt="bengkel1" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/product-matras-1.jpg') }}" alt="" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/product-matras-2.jpg') }}" alt="" onclick="openFullImg(this.src)">
    <img src="{{ asset('img/unknown-product.jpg') }}" alt="" onclick="openFullImg(this.src)">
</div>
@endsection

@section('scripts')
<script>
    let fullImgBox = document.getElementById('fullImgBox')
    let fullImg = document.getElementById('fullImg')

    function openFullImg(pic) {
        fullImgBox.style.display = 'flex';
        fullImg.src = pic;
    }

    function closeFullImg() {
        fullImgBox.style.display = 'none';
    }
</script>
@endsection