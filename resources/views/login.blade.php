@extends('layout')
@section('judul', 'Masuk')

@section('isi')
<div style="max-width:340px; margin:auto">
    <h1>Masuk ke dapur</h1>
    @error('username') <p style="color:#b00020">{{ $message }}</p> @enderror
    <form method="POST" action="{{ route('login') }}" style="flex-direction:column">
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}" required>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <button>Masuk</button>
    </form>
</div>
@endsection
