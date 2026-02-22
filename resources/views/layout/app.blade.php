<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; }
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            background: #2c3e50;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
            margin: 5px 0;
        }
        .sidebar a:hover { background: #1abc9c; border-radius: 5px; }
        .content { margin-left: 240px; padding: 20px; }
        .card { cursor: pointer; transition: 0.3s; }
        .card:hover { transform: scale(1.05); }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center">SCHOOL</h4>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('students.create') }}">Add Student</a>
        {{-- Editing a student needs ID, so remove this from sidebar --}}
        {{-- <a href="{{ route('students.edit') }}">Edit Student</a> --}}
        {{-- You can add other links later --}}
        <a href="#">Attendance</a>
        <a href="#">Timetable</a>
        <a href="#">Exams</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>@yield('page-title')</h2>
            <div>
                <img src="https://via.placeholder.com/40" class="rounded-circle" alt="Profile">
            </div>
        </div>

        <!-- Page Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>