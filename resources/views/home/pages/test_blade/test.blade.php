<!DOCTYPE html>
<html>
<head>
    <title>Current Weight</title>
</head>
<body>
    <h1>Current Weight</h1>
    @if($weight)
        <p>Latest Gross Weight: {{ $weight }} g</p>
    @else
        <p>No weight data received yet.</p>
    @endif
</body>
</html>
