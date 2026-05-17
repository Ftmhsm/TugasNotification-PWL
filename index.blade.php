<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Notifikasi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($notifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST" class="mb-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                        Tandai Semua Sudah Dibaca
                    </button>
                </form>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <table class="w-full border border-gray-300 dark:border-gray-600">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-gray-700">
                                    <th class="border px-3 py-2">No</th>
                                    <th class="border px-3 py-2">Judul</th>
                                    <th class="border px-3 py-2">Pesan</th>
                                    <th class="border px-3 py-2">Status</th>
                                    <th class="border px-3 py-2">Tanggal</th>
                                    <th class="border px-3 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($notifications as $notification)
                                    <tr>
                                        <td class="border px-3 py-2">{{ $loop->iteration }}</td>
                                        <td class="border px-3 py-2">{{ $notification->data['title'] ?? '-' }}</td>
                                        <td class="border px-3 py-2">{{ $notification->data['message'] ?? '-' }}</td>
                                        <td class="border px-3 py-2">
                                            @if (is_null($notification->read_at))
                                                <span class="px-2 py-1 bg-yellow-200 text-yellow-800 rounded">
                                                    Belum dibaca
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-green-200 text-green-800 rounded">
                                                    Sudah dibaca
                                                </span>
                                            @endif
                                        </td>
                                        <td class="border px-3 py-2">
                                            {{ $notification->created_at->format('d-m-Y H:i') }}
                                        </td>
                                        <td class="border px-3 py-2">
                                            @if (is_null($notification->read_at))
                                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">
                                                        Tandai Dibaca
                                                    </button>
                                                </form>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 p-6 rounded shadow text-gray-900 dark:text-gray-100">
                    Belum ada notifikasi.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>