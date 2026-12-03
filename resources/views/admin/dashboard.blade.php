@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Dashboard Admin</div>
        <div class="card-body">
            Selamat datang, {{ Auth::user()->name }}. Anda login sebagai Admin.
        </div>
    </div>
</div>
@endsection
