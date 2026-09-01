<!doctype html>
<html lang="it">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Meraviglie fatte a mano</title>

    <link
        rel="stylesheet"
        href="/style.css"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body>

    <x-navbar />

    {{ $slot }}

</body>

</html>