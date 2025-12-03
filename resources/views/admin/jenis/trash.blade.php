<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trash - Jenis Pesawat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
<div class="min-h-screen bg-gray-100 dark:bg-gray-900">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Header Section -->
                    <div class="flex justify-between items-center mb-4">
                        <h1 class="text-xl font-semibold">Trash - Jenis Pesawat</h1>
                        <a href="{{ route('jenis.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition duration-300">
                            &larr; Back to List
                        </a>
                    </div>

                    <!-- Success Notification -->
                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-200 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Table Section -->
                    <div class="overflow-x-auto relative">
                        <table class="min-w-full bg-white dark:bg-gray-800 border dark:border-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Description</th>
                                    <th class="py-3 px-6 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($trashedJenis as $index => $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="py-4 px-6">{{ $trashedJenis->firstItem() + $index }}</td>
                                        <td class="py-4 px-6">{{ $item->name }}</td>
                                        <td class="py-4 px-6">{{ Str::limit($item->description, 50, '...') }}</td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="flex justify-center items-center space-x-2">
                                                <!-- Restore Button Form -->
                                                <form action="{{ route('jenis.restore', $item->jenis_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to restore this item?');">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded-md text-sm hover:bg-blue-600 transition">Restore</button>
                                                </form>
                                                <!-- Force Delete Button Form -->
                                                <form action="{{ route('jenis.forceDelete', $item->jenis_id) }}" method="POST" onsubmit="return confirm('PERMANENT DELETE! This action cannot be undone. Are you sure?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded-md text-sm hover:bg-red-700 transition">Delete Permanently</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 px-6 text-center text-gray-500 dark:text-gray-400">
                                            Trash is empty.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $trashedJenis->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
</body>
</html> 
