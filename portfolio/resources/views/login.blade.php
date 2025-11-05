@extends('layouts.app')

@section('title','Login')

<link rel="stylesheet" href="{{ asset('css/login.css') }}">

@section('content')
<div class="login-container">
    <h2>Resume Login</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        {{-- Username Field --}}
        <div class="form-group">
            <label for="username">Username:</label>
            <input
                type="text"
                class="form-control @error('username') is-invalid @enderror"
                id="username"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Password Field --}}
        <div class="form-group mb-4">
            <label for="password">Password:</label>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn">Login</button>
        </div>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            {{ $errors->first() }}
        </div>
    @endif
</div>
@endsection
