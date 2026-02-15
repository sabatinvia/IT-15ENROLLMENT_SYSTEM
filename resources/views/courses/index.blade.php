<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>
    <h1>Course List</h1>
    <ul>
        @foreach($courses as $course)
            <li>
                {{ $course->course_code }}: {{ $course->course_name }} 
                (<a href="/courses/{{ $course->id }}">View Students</a>)
            </li>
        @endforeach
    </ul>
</body>
</html>