<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="px-6 py-6 bg-gray-50 border-b border-gray-200">
                    <h2 class="text-2xl font-semibold text-gray-900">Upload Bukti Pembayaran</h2>
                    <p class="mt-2 text-sm text-gray-600">Silakan unggah bukti transfer Anda untuk memproses pembayaran booking.</p>
                </div>
                <div class="p-6">
                    <div class="grid gap-6 lg:grid-cols-2">
                        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                            <h3 class="text-lg font-semibold text-gray-900">Detail Booking</h3>
                            <div class="mt-4 space-y-3 text-sm text-gray-700">
                                <div>
                                    <span class="font-medium">Konsol:</span> {{ $booking->console->name }}
                                </div>
                                <div>
                                    <span class="font-medium">Unit:</span> #{{ $booking->unit_number }}
                                </div>
                                <div>
                                    <span class="font-medium">Waktu Mulai:</span> {{ \Carbon\Carbon::parse($booking->start_time)->translatedFormat('d F Y, H:i') }}
                                </div>
                                <div>
                                    <span class="font-medium">Waktu Selesai:</span> {{ \Carbon\Carbon::parse($booking->end_time)->translatedFormat('d F Y, H:i') }}
                                </div>
                                <div>
                                    <span class="font-medium">Total Harga:</span> Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </div>
                                <div>
                                    <span class="font-medium">Status:</span>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
                                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-gray-200 p-5">
                            @if (session('success'))
                                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4 text-green-800">
                                    {{ session('success') }}
                                </div>
                            @endif
                            @if ($errors->any())
                                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-red-800">
                                    <ul class="list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('payment.upload', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                @csrf
                                <div>
                                    <label for="payment_proof" class="block text-sm font-medium text-gray-700">Pilih bukti transfer</label>
                                    <p class="mt-1 text-sm text-gray-500">Format JPG, PNG. Maksimal 2MB.</p>
                                    <div class="mt-3 flex items-center justify-center rounded-lg border border-dashed border-gray-300 px-6 py-6">
                                        <div class="text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                                            </svg>
                                            <div class="mt-2">
                                                <input id="payment_proof" name="payment_proof" type="file" accept="image/*" class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4">
                                    <h3 class="text-sm font-semibold text-gray-900">Instruksi Pembayaran</h3>
                                    <ul class="mt-3 space-y-2 text-sm text-gray-600">
                                        <li>1. Transfer ke rekening yang tertera di halaman konfirmasi.</li>
                                        <li>2. Unggah bukti transfer yang jelas dan dapat terbaca.</li>
                                        <li>3. Tunggu konfirmasi admin setelah bukti diterima.</li>
                                    </ul>
                                </div>

                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('customer.history') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                                        Kembali
                                    </a>
                                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                                        Upload Bukti Transfer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>