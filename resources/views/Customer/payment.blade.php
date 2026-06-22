<x-app-layout>

    <div class="max-w-4xl mx-auto py-8">

        <div class="bg-white p-6 rounded shadow">

            <h2 class="text-2xl font-bold mb-4">
                Pembayaran Booking
            </h2>

            <p>Silakan transfer ke rekening berikut:</p>

            <div class="border p-4 rounded mt-3">

                <p><strong>Bank BCA</strong></p>
                <p>1234567890</p>
                <p>Rental PS Tigis</p>

            </div>

            <div class="mt-4">

                <p>Total Pembayaran:</p>

                <h3 class="text-2xl font-bold">
                    Rp {{ number_format($booking->total_price) }}
                </h3>

            </div>

        </div>

    </div>

</x-app-layout>