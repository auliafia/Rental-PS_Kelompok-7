<x-admin-layout>
    <x-slot name="header">
        {{ __('Manajemen Booking') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert Section -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Filter dan Search Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form id="admin-filter-form" action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Awal</label>
                            <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                            <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">Cari</button>
                            <a href="{{ route('admin.bookings.index') }}" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition text-center">Reset</a>
                        </div>

                        <div class="flex items-end justify-end">
                            <button type="button" id="open-report-modal" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-900 transition">Cetak Laporan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Konsol</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Mulai</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu Selesai</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($bookings as $booking)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $booking->user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $booking->console->name }}</div>
                                            <div class="text-sm text-gray-500">#{{ $booking->unit_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ \Carbon\Carbon::parse($booking->start_time)->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ \Carbon\Carbon::parse($booking->end_time)->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span @class([
                                                'px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full',
                                                'bg-orange-100 text-orange-800' => in_array($booking->status, ['unpaid', 'waiting_verification', 'waiting_payment']),
                                                'bg-yellow-100 text-yellow-800' => $booking->status == 'pending',
                                                'bg-blue-100 text-blue-800' => $booking->status == 'confirmed',
                                                'bg-red-100 text-red-800' => $booking->status == 'cancelled',
                                                'bg-green-100 text-green-800' => $booking->status == 'completed',
                                            ])>
                                                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-medium">
                                            <div class="flex flex-wrap gap-2">
                                                @if (in_array($booking->status, ['unpaid', 'waiting_verification', 'waiting_payment', 'pending']))
                                                    <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST" class="inline confirm-form" data-action="Konfirmasi">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-xs transition">Konfirmasi</button>
                                                    </form>
                                                    <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="inline confirm-form" data-action="Batalkan">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-xs transition">Batalkan</button>
                                                    </form>
                                                @elseif ($booking->status == 'confirmed')
                                                    <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST" class="inline confirm-form" data-action="Selesaikan">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-xs transition">Selesaikan</button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-400 text-xs">-</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada data booking.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4 text-sm text-gray-600">Showing {{ $bookings->firstItem() ?? 0 }} to {{ $bookings->lastItem() ?? 0 }} of {{ $bookings->total() }} results</div>
                    <div class="mt-2">{{ $bookings->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="report-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg w-96 p-6">
            <h3 class="text-lg font-semibold mb-4">Cetak Laporan</h3>
            <form action="{{ route('admin.bookings.report') }}" method="GET" target="_blank">
                <div class="mb-3">
                    <label class="block text-sm text-gray-700 mb-1">Tanggal Awal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 border rounded" />
                </div>
                <div class="mb-3">
                    <label class="block text-sm text-gray-700 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 border rounded" />
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" id="close-report-modal" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Cetak PDF</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // SweetAlert Confirm for Actions
        document.querySelectorAll('.confirm-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const action = this.getAttribute('data-action');

                Swal.fire({
                    title: 'Konfirmasi',
                    text: `Apakah Anda yakin ingin ${action} booking ini?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });

        // Report modal (defensive)
        const reportModal = document.getElementById('report-modal');
        const openReportBtn = document.getElementById('open-report-modal');
        const closeReportBtn = document.getElementById('close-report-modal');

        function openReportModal() {
            if (!reportModal) return;
            reportModal.classList.remove('hidden');
            reportModal.classList.add('flex');
        }

        function closeReportModal() {
            if (!reportModal) return;
            reportModal.classList.add('hidden');
            reportModal.classList.remove('flex');
        }

        if (openReportBtn) openReportBtn.addEventListener('click', openReportModal);
        if (closeReportBtn) closeReportBtn.addEventListener('click', closeReportModal);
        if (reportModal) {
            reportModal.addEventListener('click', function(e) {
                if (e.target === reportModal) closeReportModal();
            });
        }

        // Fallback: ensure filter form submits even if some script prevents default
        const adminFilterForm = document.getElementById('admin-filter-form');
        if (adminFilterForm) {
            adminFilterForm.addEventListener('submit', function(e) {
                // allow normal submit if not prevented; set a tiny timeout to detect
                let prevented = false;
                const origPrevent = e.preventDefault;
                e.preventDefault = function() { prevented = true; origPrevent.call(e); };
                setTimeout(() => {
                    if (prevented) {
                        // build query and navigate
                        const params = new URLSearchParams(new FormData(adminFilterForm)).toString();
                        const url = adminFilterForm.getAttribute('action') + (params ? ('?' + params) : '');
                        window.location.href = url;
                    } else {
                        adminFilterForm.submit();
                    }
                }, 10);
            });
        }
    </script>
</x-admin-layout>
