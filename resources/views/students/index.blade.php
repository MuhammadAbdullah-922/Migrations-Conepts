@extends('layout.app')

@section('page-title', 'Students Dashboard')

@section('content')
<div class="row g-3">
    <!-- Add New Student Card -->
    <div class="col-md-3">
        <div class="card text-center p-3" onclick="window.location='{{ route('students.create') }}'">
            <div class="card-body">
                <h5 class="card-title">Add Student</h5>
            </div>
        </div>
    </div>

    <!-- List Students -->
    @foreach($students as $student)
    <div class="col-md-3">
        <div class="card p-3">
            <div class="card-body">
                <h5>{{ $student->name }}</h5>
                <p>{{ $student->email }}</p>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete student?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection