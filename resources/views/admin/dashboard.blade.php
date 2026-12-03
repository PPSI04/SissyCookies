@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Admin Dashboard</div>
        <div class="card-body">
            Welcome, {{ Auth::user()->name }}. You are logged in as Admin.
        </div>
    </div>
</div>
@endsection
