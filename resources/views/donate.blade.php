<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Donate</title>
</head>

<body>
    @include('layouts.navigation')

    <main>
        <section class="bg-[#071D33] p-12">
            <div>
                <form action="{{ route('donate.store') }}" method="POST"
                    class="flex flex-col gap-4 bg-[#f3f7f8] w-1/2 p-6">
                    @csrf
                    <h1 class="text-5xl font-bold text-[#071D33]">Donate</h1>
                    <div class="flex">
                        <label class="flex items-center justify-center
                           w-1/2 h-20 rounded-l
                           border-gray-300 cursor-pointer
                           has-[:checked]:bg-blue-500
                           has-[:checked]:text-white
                           has-[:checked]:border-blue-500">
                            <input type="radio" id="oneTime" name="duration" value="oneTime" class="sr-only" checked>
                            One Time
                        </label>
                        <label for="monthly" class="flex items-center justify-center
                           w-1/2 h-20 rounded-l
                           border-gray-300 cursor-pointer
                           has-[:checked]:bg-blue-500
                           has-[:checked]:text-white
                           has-[:checked]:border-blue-500">
                            <input type="radio" id="monthly" name="duration" value="monthly" class="sr-only">
                            Monthly
                        </label>
                    </div>

                    <input type="text" name="amount" placeholder="Amount">
                    @error('amount')
                        {{ $message }}
                    @enderror

                    <input type="submit" class="bg-[#01CBE1] text-white py-2 px-4 rounded">
                </form>
            </div>
            <div>
                <h2>Thank you for your donation!</h2>
            </div>
        </section>
    </main>
</body>

</html>