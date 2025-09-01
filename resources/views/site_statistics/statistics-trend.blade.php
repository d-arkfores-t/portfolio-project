<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Site Statistics Report</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/analytics.css') }}">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/AntoineAugusti/EasyPHPCharts@master/examples/ChartJS.min.js"></script>
</head>
<body>
        @if (isset($username))
            <header><h2>{{ $graphdescription }}  : {{ $searchurl }} From : {{ $rangestartlabel }} To : {{ $rangeendlabel }}</h2></header><br>
            <div class="trendingchartdiv">
            {!!  $graphrender !!}
            </div>
            <footer>
                <p>Copyright : Workplace Development Trust</p>
            </footer>
        @else
            <p>No user credentials passed - not proceeding!</p>
        @endif
        </body>
</html>
