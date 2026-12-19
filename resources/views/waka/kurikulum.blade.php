<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Waka Kurikulum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="waka-page">
    <div
        data-kurikulum-app
        data-api-base="{{ url('/api') }}"
    ></div>
</body>
</html>
