<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chirper</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-200 relative h-screen">

    <nav class="bg-pink-300 flex justify-between items-center p-6 h-[6%]">
        <a href="/">
            <div class="w-35 h-12 flex justify-between">
                <div class="w-12 h-12">
                    <img src="{{ asset('images/hello-kitty.png') }}" alt="">
                </div>
                <div class="text-2xl my-auto font-bold text-blue-500">Chirper</div>
            </div>
        </a>

        <div>
            <a class="border border-red-500 p-2 rounded-sm mr-3" href="/login">Login</a>
            <a class="bg-pink-500 p-2 rounded-sm border border-pink-500" href="/signup">Cadastro</a>
        </div>
    </nav>

    <main class="flex flex-col items-center justify-center h-[94%] overflow-hidden">
        {{ $slot }}
    </main>

</body>
</html>