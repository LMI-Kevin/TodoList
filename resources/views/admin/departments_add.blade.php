@extends('admin.layout')

@section('title')
Add Department
@endsection

@section('content')

<form method="POST" action={{ route('departments_store') }}>
    @csrf
    <input type="text" name="department_name">
    <input type="text" name="department_code">
    <select name="department_head">
        @foreach($ict as $ict)
            <option value={{ $ict->id }}>{{ $ict->username }}</option>
        @endforeach
    </select>
    <button type="submit">Add Department</button>
</form>

@endsection