@extends('layouts.dashboard')
@section('title', 'Profile')
@section('content')
<div class="form">
    <h2>{{ auth()->user()->name }}</h2>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Bergabung: {{ auth()->user()->created_at->format('d-m-Y') }}</p>
</div>
@endsection