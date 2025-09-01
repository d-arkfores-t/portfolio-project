<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCORM Receiver</title>
    <style>
        html {
            overflow: hidden;
        }
    </style>
    <script>
        window.alert = function() {
            debugger;
        }
        window.ENTRY_URL = '{!! $receiverFrameUrl !!}';
        window.SUSPEND_ENDPOINT = '{!! $suspendEndpoint !!}';
        window.SUSPEND_DATA = '{!! $suspendData !!}';
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.8.2/jquery.min.js"></script>
    <script src="{{ asset('js/scorm-adapter.js', true) }}"></script>
</head>
<body>
<main>
    <iframe src="" id="wdtScormContent" width="100%" frameborder="0"></iframe>
    <div id="frame-container" style="display: none"></div>
</main>
</body>
</html>
