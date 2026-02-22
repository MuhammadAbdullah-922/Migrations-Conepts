@extends('layout.app')

@section('page-title', 'Edit Student')

@section('content')
<div class="card p-4" style="max-width:600px;">
    <h2>Edit Student</h2>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Update Form -->
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $student->name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $student->email) }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Student
        </button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            Back to List
        </a>
    </form>
</div>
@endsection