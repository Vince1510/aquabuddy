<html>

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<main>
    <div class=" flex flex-col gap-10 m-10 w-80">
        <x-primary-button>Hier de inhoud van de knop</x-primary-button>
        <x-secondary-button>Hier de inhoud van de knop</x-secondary-button>
        <x-toggle-switch name="Hier de naam van de switch"></x-toggle-switch>
        <x-input name="Hier de naam van de input"></x-input>
        <x-search name="search">Vul hier de inhoud in</x-search>

    </div>
    <x-form action="">
        <h1 class=" text-3xl text-blue-950 font-bold">Example Form</h1>
        <div class=" flex gap-1">
            <x-input name="Voornaam"></x-input>
            <x-input name="Achternaam"></x-input>
        </div>
        <x-input type="email" name="email"></x-input>
        <x-input type="password" name="Wachtwoord"></x-input>
        <x-primary-button type="submit">Inloggen</x-primary-button>
    </x-form>
    <x-team-card></x-team-card>

</main>

</html>