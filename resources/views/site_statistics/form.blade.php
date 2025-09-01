<!DOCTYPE html>
<html>
<head>
    <title>Analytics Reporting</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="/css/analytics.css">
</head>
<body>
<header><h1>WDT LMS Analytics</h1></header>
<form  method="post" action="{{ route('site_statistics.report', [], false ) }}">
        <div class="formcontainer">
            @csrf
            <label for="lmsurl"><strong>Client URL :</strong></label>
            <input class="reporttext" type="text" placeholder="Enter Client URL" name="cliname" required>
            <label for="range" style="margin-left:20px"><strong>Enter Report Range:</strong></label>
            <select class="reportselect" name="range"  id="range">
                  <option value="1month">Last 4 weeks</option>
                  <option value="3months">Last 3 months</option>
                  <option value="6months">Last 6 months</option>
                  <option value="1year">Last 12 months</option>
            </select>
            <input type="hidden" id="username" name="username" value="{{ $username }}">
            <input type="hidden" id="reporttype" name="reporttype" value="{{ $reporttype}}">
        <button type="submit">Go !</button>
        </div></form>
        <footer>
        <p>Copyright : Workplace Development Trust</p>
    </footer>
