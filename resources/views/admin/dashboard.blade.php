@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header">Admin Dashboard</div>
        <div class="card-body">
            Welcome, {{ Auth::user()->name }}. You are logged in as Admin.
        </div>
    </div>
</div>
@endsection
