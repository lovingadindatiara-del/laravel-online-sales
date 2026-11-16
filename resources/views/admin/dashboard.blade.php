@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="hero">
        <h1>Dashboard Admin</h1>

        <p>
            Selamat datang, {{ auth()->user()->name }}!
        </p>

        <p>
            Anda berhasil masuk sebagai administrator
            Ruang Belanja.
        </p>
    </section>
@endsection