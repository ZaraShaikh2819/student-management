<!Doctype html>
<html>

<head>
    <title>Teachers</title>
</head>

<body>
    <table border="1" cellpadding="10">
        <tr>
            <th>Teacher ID</th>
            <th>Name</th>
            <th>Course</th>
        </tr>
        @foreach($teacher as $teachers)
            <tr>
                <td>{{ $teachers['teacher_id'] }}</td>
                <td>{{ $teachers['name'] }}</td>
                <td>{{ $teachers['course'] }}</td>
            </tr>

        @endforeach
    </table>
</body>

</html>