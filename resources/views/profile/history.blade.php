<x-app-layout>
    <section class="bg-[#071D33] text-white">
        <h1>Total amount donated</h1>
        <span>{{$totalDonation}}</span>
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
                    <td>{{$donation->amount}}</td>
                    <td>{{$donation->monthly? 'monthly': 'one time'}}</td>
                </tr>
            </tbody>
            @endforeach
        </table>
    </section>


</x-app-layout>
