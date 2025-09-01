<!DOCTYPE html public "-//w3c//dtd html 4.0 transitional//en">
<html>
<head>
    <title>SCORM Connector Wrapper</title>
    <style>
        body, table, td, th, li {
            font-family: Arial, Verdana, Helvetica, sans-serif;
            font-size: 100%;
        }
        body {
            margin:0px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/jquery1.7.2@2.0.0/jquery-1.7.2.min.js"></script>
    <script src="{{ asset('scorm/scorm-api.js', true) }}"></script>
    <script>
        window.CONNECTOR_DETAILS = {
            'type': '{{ \App\Enums\ConnectorTypeEnum::PREDEFINED->value }}',
            'connectorApi': '{{ $connectorApi }}',
            'receiverUrl': '{{ $receiverUrl }}',
            'courseName': '{{ $courseName }}',
            'lessonId': '{{ $lessonId }}',
            'userId': doLMSGetValue('cmi.core.student_id'),
            'userName': doLMSGetValue('cmi.core.student_name'),
            'organisationId': $(window.parent.document.documentElement).first().data('tenantidnumber'),
        };
    </script>
    <script src="{{ asset('js/course-connector.js', true) }}"></script>
    <style>
        iframe {
            width: 100%;
            height: 100%;
        }
    </style>
</head>
<body>
    <iframe id="connectorFrame" frameborder="0"></iframe>
</body>
</html>
