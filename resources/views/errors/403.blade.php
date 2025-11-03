@extends('templates.layouts.app')

@section('title', '403 Error Page')

@section('content')

<div class="error-page">
    <h2 class="headline text-danger">403</h2>

    <div class="error-content">
        <h3><i class="fas fa-exclamation-circle text-danger"></i> Oops! Access forbidden.</h3>

        <p>
            Anda tidak memiliki izin untuk mengakses halaman ini.
            Sementara itu, Anda dapat <a href="{{ url('/') }}">kembali ke dashboard</a> atau menghubungi admin jika ini adalah kesalahan.
        </p>
    </div>
    <!-- /.error-content -->
</div>

@endsection