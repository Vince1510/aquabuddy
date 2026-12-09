<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Donation receipt</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
</head>

<body class="bg-slate-100 p-8 print:bg-white print:p-0">
    <main class=" flex flex-col gap-10">
        <section
            class="mx-auto max-w-2xl rounded-xl bg-white p-8 shadow print:max-w-none print:rounded-none print:p-0 print:hidden">
            <h1 class=" text-xl mb-5 font-bold">Your credentials</h1>
            <form id="credentials" class=" flex flex-col gap-2">
                <div class="flex items-center gap-2">
                    <x-input name="firstName">First name</x-input>
                    <x-input name="lastName">Last name</x-input>
                </div>
                <address></address>
                <x-input name="address-input">Address</x-input>
            </form>
        </section>
        <section
            class="mx-auto max-w-2xl rounded-xl bg-white p-8 shadow print:max-w-none print:rounded-none print:p-0 print:shadow-none">

            <div class="mb-6 flex justify-between items-center print:hidden">
                <a href="{{ route('profile.history') }}"
                    class=" font-semibold text-blue-600 hover:text-blue-400">back</a>
                <button type="button" onclick="window.print()"
                    class="rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                    Save as PDF
                </button>
            </div>

            <img class=" w-full self-center h-40" src="{{ asset('logo.svg') }}" alt="">
            <h1 class="mb-6 text-2xl font-bold text-slate-900">Donation receipt</h1>

            <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-3 text-slate-700">

                <dt class="font-semibold">Organisation</dt>
                <dd>Aqua Buddy</dd>

                <dt class="font-semibold">Name</dt>
                <dd id="name"></dd>

                <dt class="font-semibold">Address</dt>
                <dd id="address"></dd>

                <dt class="font-semibold">Email</dt>
                <dd>{{ $donation->user->email }}</dd>

                <dt class="font-semibold">Date</dt>
                <dd>{{ date('d-m-Y', strtotime($donation->created_at)) }}</dd>

                <dt class="font-semibold">Value</dt>
                <dd>€{{ $donation->amount }}</dd>

                <dt class=" font-semibold">Donatienummer</dt>
                <dd>#e{{ $donation->id }}</dd>
                <dt class=" font-semibold"> Signature</dt>
                <dd class=" border-b-2 border-dotted border-black"></dd>
            </dl>
        </section>
    </main>
</body>
<script>
    const credentialsForm = document.querySelector('#credentials');
    const firstNameInput = document.querySelector('#firstName');
    const lastNameInput = document.querySelector('#lastName');
    const addressInput = document.querySelector('#address-input');

    const receiptName = document.querySelector('#name');
    const receiptAddress = document.querySelector('#address');

    receiptName.textContent = firstNameInput.value + " " + lastNameInput.value;
    receiptAddress.textContent = addressInput.value
    credentialsForm.addEventListener('input', function () {
        fullName = firstNameInput.value + " " + lastNameInput.value;
        receiptName.textContent = fullName

        receiptAddress.textContent = addressInput.value;
    })
</script>

</html>