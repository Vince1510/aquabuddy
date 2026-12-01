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
            <form action="{{ route('donate.store') }}" method="POST" class="flex flex-col gap-4 bg-[#f3f7f8] w-1/2">
                @csrf
                <h1>Donate</h1>
                <div>
                    <input type="radio" id="oneTime" name="duration" value="oneTime">
                    <label for="oneTime">One Time</label>
                    <input type="radio" id="monthly" name="duration" value="monthly">
                    <label for="monthly">Monthly</label>
                </div>

                <input type="text" name="amount" placeholder="Amount">
                @error('amount')
                {{ $message }}
                @enderror

                <input type="submit">
            </form>
        </div>
        <div>
            <h2>Thank you for your donation!</h2>
        </div>
    </section>
</main>
</body>
</html>
