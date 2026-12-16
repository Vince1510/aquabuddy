<x-app-layout>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }
    </style>
    <main class="min-h-screen bg-gray-100 px-4 py-8 print:bg-white print:px-0 print:py-0">
        <div class="mx-auto flex max-w-4xl flex-col gap-6">
            <section class="rounded-md border border-gray-200 bg-white p-6 shadow-sm print:hidden">
                <h1 class="mb-5 text-xl font-bold text-gray-900">Your credentials</h1>
                <form id="credentials" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <x-input name="firstName">First name</x-input>
                        <x-input name="lastName">Last name</x-input>
                    </div>
                    <x-input name="address-input">Address</x-input>
                </form>
            </section>
            <section class="rounded-md border border-gray-200 bg-white p-6 shadow-sm print:border-0 print:p-0 print:shadow-none">
                <div class="mb-6 flex items-center justify-between print:hidden">
                    <a href="{{ route('profile.history') }}"
                        class="font-semibold text-brand-cyan-dark hover:text-brand-ocean">Back</a>
                    <button type="button" onclick="window.print()"
                        class="rounded-sm bg-brand-cyan px-4 py-2 font-semibold text-brand-navy hover:bg-brand-cyan-hover">
                        Save as PDF
                    </button>
                </div>

                <img class="mx-auto mb-6 h-24 w-auto object-contain" src="{{ asset('logo.svg') }}" alt="AquaBuddy">
                <h1 class="mb-6 text-2xl font-bold text-gray-900">Donation receipt</h1>

                <dl class="grid grid-cols-1 gap-x-6 gap-y-3 text-gray-700 sm:grid-cols-receipt">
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

                    <dt class="font-semibold">Donation number</dt>
                    <dd>#{{ $donation->id }}</dd>
                    <dt class="font-semibold">Signature</dt>
                    <dd class="border-b-2 border-dotted border-black"></dd>
                </dl>
            </section>
        </div>
    </main>
<script>
    const credentialsForm = document.querySelector('#credentials');
    const firstNameInput = document.querySelector('#firstName');
    const lastNameInput = document.querySelector('#lastName');
    const addressInput = document.querySelector('#address-input');

    const receiptName = document.querySelector('#name');
    const receiptAddress = document.querySelector('#address');

    receiptName.textContent = firstNameInput.value + " " + lastNameInput.value;
    receiptAddress.textContent = addressInput.value;
    credentialsForm.addEventListener('input', function () {
        const fullName = firstNameInput.value + " " + lastNameInput.value;
        receiptName.textContent = fullName;

        receiptAddress.textContent = addressInput.value;
    })
</script>
</x-app-layout>