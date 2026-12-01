@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Dashboard Admin</div>
        <div class="card-body">
            Selamat datang, {{ Auth::user()->name }}. Anda login sebagai Admin.
            <p>
                <a href="{{ route('admin.production-quotas.index') }}" 
                class="btn btn-primary">Kelola Kuota Produksi (Modul 6)
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
