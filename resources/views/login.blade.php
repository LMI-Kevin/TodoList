@extends('layout.layout')

@section('title')
Login
@endsection

@section('content')

<div>
    <form method="POST" action="{{ route('login_user') }}">
        @csrf
        <input type="email" name="email">
        <input type="password" name="password">
        <button type="submit">Login</button>
    </form>
</div>

@endsection