<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('layouts.navigation')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body>
<header>
    <h1>Community browser</h1>
    <p>Find your goal</p>
</header>

<main>
    @foreach($communities as $community)
        <div>
            <h2>{{ $community->name }}</h2>
            <p>{{ $community->description }}</p>
            <p>{{ $community->goal }}</p>
            <p>{{ $community->progress }}</p>
            @if(auth()->check() && !in_array($community->id, $userCommunities->pluck('community_id')->toArray()))
                <form action="{{ route('community.join') }}" method="POST">
                    @csrf
                    <input type="hidden" name="community_id" value="{{ $community->id }}">
                    <x-primary-button>Join</x-primary-button>
                </form>
            @endif
        </div>
    @endforeach
</main>

</body>
</html>
