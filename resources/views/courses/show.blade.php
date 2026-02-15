<!DOCTYPE html>
<html>
<head>
    <title>Course Details</title>
</head>
<body>
    <h1>Course: {{ $course->course_name }}</h1>
    <p>Code: {{ $course->course_code }}</p>
    <p>Capacity: {{ $course->capacity }}</p>

    <hr>
    <h3>List of Enrolled Students</h3>
    <ul>
        @foreach($course->students as $student)
            <li>{{ $student->student_number }} - {{ $student->first_name }} {{ $student->last_name }}</li>
        @endforeach
    </ul>
    <a href="/courses">Back to list</a>
</body>
</html>