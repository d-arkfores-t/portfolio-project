
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}" type="text/css">



    <title>{{ config('app.name') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css"
          integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw=="
          crossorigin="anonymous"
          referrerpolicy="no-referrer" />
    <!-- In page graphing -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/AntoineAugusti/EasyPHPCharts@master/examples/ChartJS.min.js"></script>
</head>

<body>
    <div id="app">
        <app></app>
    </div>
</body>
<script src="{{ mix('/js/app.js') }}"></script>

</html>
