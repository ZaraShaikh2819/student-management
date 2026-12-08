<!Doctype html>
<html>

<head>
    <title>Students</title>
</head>

<body>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Course</th>
            <th>Marks</th>
        </tr>
        @foreach($students as $student)
            <tr>
                <td>{{ $student['name'] }}</td>
                <td>{{ $student['course'] }}</td>
                <td>{{ $student['marks'] }}</td>
            </tr>

        @endforeach
    </table>
</body>

</html>