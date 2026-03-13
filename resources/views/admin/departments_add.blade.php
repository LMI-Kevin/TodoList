@extends('layout')

@section('title')
Add Department
@endsection

@section('content')

<form method="POST">
    <input type="text" name="dept_name">
    <input type="text" name="dept_code">
    
</form>

@endsection