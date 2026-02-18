<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoom Meeting Invitation</title>
</head>
<body>
    <h1>You have been invited to a Zoom Meeting</h1>
    <p><strong>Topic:</strong> {{ $meeting['topic'] }}</p>
    <p><strong>Start Time:</strong> {{ \Carbon\Carbon::parse($meeting['start_time'])->toDayDateTimeString() }}</p>
    <p><strong>Duration:</strong> {{ $meeting['duration'] }} minutes</p>
    <p><strong>Join URL:</strong> <a href="{{ $meeting['join_url'] }}">{{ $meeting['join_url'] }}</a></p>
    <p><strong>Meeting ID:</strong> {{ $meeting['id'] }}</p>
    <p><strong>Password:</strong> {{ $meeting['password'] }}</p>
</body>
</html>
