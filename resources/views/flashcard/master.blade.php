<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Smart Flashcard</title>
    <link rel="stylesheet" href="index.css" />
    <link rel="stylesheet" href="../CSS-FLASHCARD/css-flashcard.css" />
    <link rel="stylesheet" href="{{ asset('css/smart-flashcard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Friends.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Post.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Ourdecks.css') }}">
    <link rel="stylesheet" href="{{ asset('IMG-FLASHCARD') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="app flex h-screen">
        @include('flashcard.sidebar')

        <!-- Main content -->
        <div class="main-content flex-1 p-4 overflow-y-auto transition-all duration-300">
            @yield('content')
        </div>
    </div>

    <script src="{{ asset('js/smart-flashcard.js') }}"></script>
</body>

</html>
