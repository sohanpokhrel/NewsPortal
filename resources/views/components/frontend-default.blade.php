<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $portal->name ?? 'ggggg' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="/frontned/css/style.css">
    <link rel="stylesheet" href="/fontawesome/all.min.css">
    <link rel='shortcut icon' type='image/x-icon' href='{{ asset($portal->image ?? "") }}' />

    <style>
        .container {
            width: 90%;
            margin: auto;
        }
    </style>



</head>

<body>

    <header>
        <x-frontend-navbar />
    </header>

    <main>
        <a href="{{ route('reporterForm') }}"
            class="fixed px-4 py-3 text-white transition bg-[#f93d01] rounded-full shadow-lg bottom-6 right-6 hover:bg-[#ff7043] focus:outline-none focus:ring-2 focus:ring-[#f93d01] focus:ring-offset-2">
            Apply for Reporter
        </a>
        {{ $slot }}
    </main>

    <footer>
        <x-frontend-footer />
    </footer>
</body>

</html>
