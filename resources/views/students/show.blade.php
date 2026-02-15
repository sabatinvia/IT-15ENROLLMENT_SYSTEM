<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
</head>
<body>
    <h1>Profile of {{ $student->first_name }} {{ $student->last_name }}</h1>
    <p>ID: {{ $student->student_number }}</p>
    <p>Email: {{ $student->email }}</p>

    <hr>
    <h3>Enrolled Courses</h3>
    <ul>
        @foreach($student->courses as $course)
            <li>{{ $course->course_code }} - {{ $course->course_name }}</li>
        @endforeach
    </ul>
    <a href="/students">Back to list</a>
</body>
</html>