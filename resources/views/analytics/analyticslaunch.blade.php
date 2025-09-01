<!DOCTYPE html>
<html>
<head>
    <title>Login form</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" href="/css/analytics.css">
</head>
<body>
<header><h2>WDT LMS Completion Analytics</h2></header>
@if (isset($message))
    <p>{{ $message }}</p>
@else
    <form action="{{ route('analytics.analyticslaunchpost', [], false ) }}" method="post">
        @csrf
        <div class="formcontainer">
            <div class="container">
                <label for="username"><strong>Username</strong></label>
                <input class="reporttext" type="text" placeholder="Enter Username" name="username" required>
                <select class="reportselect" name="reporttype" id="reporttype">
                    <option value="site">Site based analysis</option>
                    <option value="completion">Completion based analysis</option>
                </select>
            </div>
            <button type="submit">Login</button>
        </div>
    </form>
@endif
<footer>
    <p>Copyright : Workplace Development Trust</p>
</footer>
</body>
</html>
