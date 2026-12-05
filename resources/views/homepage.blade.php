<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Registered Students</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

   @if(session('user_name'))
    <div class="top-left-welcome">
        Welcome, {{ session('user_name') }}!
    </div>
    @endif

    <div class="top-bar">
        @if(session('user_name'))
            <a href="{{ url('/login') }}" class="nav-btn">Logout</a>
        @else
            <a href="{{ url('/login') }}" class="nav-btn">Login</a>
            <a href="{{ url('/register') }}" class="nav-btn">Register Student</a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h1>Registered Students</h1>

    @php
        $currentSort = request('sort', 'student_id');
        $currentDir = request('dir', 'asc');
        $nextDir = $currentDir === 'asc' ? 'desc' : 'asc';
    @endphp

    <table>
        <thead>
            <tr>
                <th>
                    <a href="{{ url('/?sort=student_id&dir=' . ($currentSort === 'student_id' ? $nextDir : 'asc')) }}" class="sort-link">
                        Student ID {!! $currentSort === 'student_id' ? ($currentDir === 'asc' ? '▲' : '▼') : '' !!}
                    </a>
                </th>
                <th>
                    <a href="{{ url('/?sort=name&dir=' . ($currentSort === 'name' ? $nextDir : 'asc')) }}" class="sort-link">
                        Name {!! $currentSort === 'name' ? ($currentDir === 'asc' ? '▲' : '▼') : '' !!}
                    </a>
                </th>
                <th>
                    <a href="{{ url('/?sort=email&dir=' . ($currentSort === 'email' ? $nextDir : 'asc')) }}" class="sort-link">
                        Email {!! $currentSort === 'email' ? ($currentDir === 'asc' ? '▲' : '▼') : '' !!}
                    </a>
                </th>
                <th>
                    <a href="{{ url('/?sort=course&dir=' . ($currentSort === 'course' ? $nextDir : 'asc')) }}" class="sort-link">
                        Course {!! $currentSort === 'course' ? ($currentDir === 'asc' ? '▲' : '▼') : '' !!}
                    </a>
                </th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->student_id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->course }}</td>
                    <td class="action-buttons">
                        <a href="{{ url('/students/' . $student->id . '/edit') }}" class="btn-edit">Edit</a>
                        <form action="{{ url('/students/' . $student->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No registered students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <img src="{{ asset('css/images/Gta6LOGO.png') }}" alt="GTA VI Logo" class="top-right-logo">

</body>
</html>