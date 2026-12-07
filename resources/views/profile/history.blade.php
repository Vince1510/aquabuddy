<x-app-layout>
    <section class="bg-[#071D33] text-white h-56  content-center text-center">
        <h1 class="p-3 text-4xl text-[#01CBE1]">Total amount donated</h1>
        <span class="text-6xl">€ {{$totalDonation}}</span>
    </section>
    <section>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donations as $donation)
                        <tr>
                            <td>{{$donation->created_at->format("d-m-Y")}}</td>
                            <td>€ {{$donation->amount}}</td>
                            <td>{{$donation->monthly ? 'monthly' : 'one time'}}</td>
                        </tr>
                    </tbody>
                @endforeach
        </table>
    </section>
</x-app-layout>