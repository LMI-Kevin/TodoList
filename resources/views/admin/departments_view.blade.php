@extends('admin.layout')

@section('title')
Departments
@endsection

@section('content')

<a href="{{ route('departments_add') }}">Add Department</a>

@endsection