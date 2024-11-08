<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$portal->name ?? 'ggggg'}}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="stylesheet" href="/frontned/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .container{
            width: 90%;
            margin: auto;
        }
    </style>

    

</head>
<body>

    <header>
        <x-frontend-navbar/>
    </header>

    <main>
        {{$slot}}
    </main>

    <footer>
        <x-frontend-footer/>
    </footer>
</body>
</html>
