<!DOCTYPE html>
<html>
<head>
    <title>Site Statistics Report</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="/css/analytics.css">
    <script type="text/javascript" src="{{ asset('vendor/easyphpcharts/ChartJS.min.js') }}"></script>
</head>
<body>
<header>
    <h1>WDT LMS Analytics</h1>
    <h1>LMS Usage: {{ $cliname }} From: {{ $rangestartlabel }} To: {{ $rangeendlabel }}</h1>
</header>
<main>
    @if(isset($graphData) && !empty($graphData))
        <table class="results-table">
            <tr>
                <th style="width:200px">Statistic</th>
                <th style="width:120px">Latest</th>
                <th style="width:120px; padding-right: 20px">Site Analysis</th>
            </tr>

            @foreach ($graphData['statistics']  as $stat)
                <tr style="height: 50px">
                    <td style="width:200px; padding-left: 25px">{{ $stat['label'] }}</td>
                    <td style="text-align:center">{{ $stat['value'] }}</td>
                    <td style="text-align:center">{{ $graphData['latestDateValue'] }}</td>
                    <td><a href="{!! $linkToGraph !!}{{ $stat['graph'] }}" target="_blank" rel="noopener noreferrer">Graph</a></td>
                </tr>
            @endforeach
        </table>
    @else
        <h2>No data found for that site for that date range</h2>
    @endif
</main>
<footer>
    <p>&copy; Workplace Development Trust</p>
</footer>
</body>
</html>
