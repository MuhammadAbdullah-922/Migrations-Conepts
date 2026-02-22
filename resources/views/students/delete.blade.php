<!-- resources/views/students/delete.blade.php -->
@extends('layout.app')

@section('page-title', 'Delete Student')

@section('content')
<div class="card p-4" style="max-width:600px;">
    <h2>Delete Student</h2>

    <p>Are you sure you want to delete this student?</p>

    <ul>
        <li><strong>Name:</strong> {{ $student->name }}</li>
        <li><strong>Email:</strong> {{ $student->email }}</li>
    </ul>

    <form action="{{ route('students.destroy', $student->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger">Yes, Delete</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection