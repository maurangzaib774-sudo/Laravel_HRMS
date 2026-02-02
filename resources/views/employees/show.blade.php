@extends('layouts.app')

@section('content')
<h1>Employee Details</h1>

<p>Name: {{ $employee->first_name }} {{ $employee->last_name }}</p>
<p>Email: {{ $employee->email }}</p>
<p>Department: {{ $employee->department->name }}</p>
<p>Skills: {{ $employee->skills->pluck('name')->join(', ') }}</p>

<a href="{{ route('employees.index') }}">Back</a>
@endsection