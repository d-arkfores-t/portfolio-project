<!DOCTYPE html>
<html>
<head>
    <title>Analytics Reporting</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="/css/analytics.css">
</head>
<body class="body-wide">
<header>
    <h2>LMS Usage: {{ $cliname }} From: {{ date('D, j F Y', $rangestart) }} To: {{ date('D, j F Y', $rangeend) }}</h2>
</header>
<main>
    <table class="results-table">
        <tr>
            <th style="text-align:left;padding:15px">Category</th>
            <th style="text-align:left">Course</th>
            <th style="width:30%:">Allocated</th>
            <th style="width:30%:">Completed</th>
            <th style="width:30%:">Deallocated</th>
        </tr>
        @foreach ($categories as $category)
            <tr style="height:40px;padding:15px">
                <td style="font-weight: bold;padding:15px">{{ $category }}</td>
            </tr>

            @foreach ($coursesdata as $courseitems)
                @foreach ($courseitems as $courseitem)
                    @php
                         if ($courseitem->category == $category) {
                    @endphp
                    <tr>
                        <td style="padding:15px"></td>
                        <td>{{ $courseitem->certif }} </td>
                        <td style="text-align:center">{{ $courseitem->totalloc }}</td>
                        <td style="text-align:center">{{ $courseitem->totcompletions }}</td>
                        <td style="text-align:center">{{ $courseitem->totdealloc }}</td>
                    </tr>
                    @php
                    }
                    @endphp
                @endforeach
            @endforeach
        @endforeach
    </table>
</main>
<footer style="margin-top:-100px">
    <p>Copyright : Workplace Development Trust</p>
</footer>
</body>
</html>
