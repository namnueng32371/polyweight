<!DOCTYPE html>
<html>
<head>
    <title>Weight Display</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>⚖️ Current Weight: <span id="weight">Loading...</span> g</h1>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function fetchWeight() {
            $.get('/api/weights/latest', function(data) {
                $('#weight').text(data.value);
            });
        }

        // เรียกทุก 1 วินาที
        setInterval(fetchWeight, 1000);
        fetchWeight();
    </script>
</body>
</html>
