<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Manage Jenis Pesawat
        </h2>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Data Jenis Pesawat</span>
            <div>
                <a href="{{ route('jenis.export-pdf') }}" class="btn btn-danger btn-sm">
                    Export PDF
                </a>
                <a href="{{ route('jenis.export') }}" class="btn btn-success btn-sm">
                    Export Excel
                </a>
                <a href="{{ route('jenis.trash') }}" class="btn btn-warning btn-sm">
                    View Trash
                </a>
                <a href="{{ route('jenis.create') }}" class="btn btn-primary btn-sm">
                    Add New
                </a>
            </div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jenis as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->description }}</td>
                                <td>
                                    <!-- Pesan konfirmasi diubah untuk soft delete -->
                                    <form onsubmit="return confirm('Are you sure you want to move this to trash?');"
                                        action="{{ route('jenis.destroy', $item->jenis_id) }}" method="POST">
                                        <a href="{{ route('jenis.edit', $item->jenis_id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        @csrf
                                        @method('DELETE')
                                        <!-- Label tombol diubah -->
                                        <button type="submit" class="btn btn-danger btn-sm">Trash</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {!! $jenis->links('pagination::bootstrap-5') !!}
        </div>
    </div>
</x-app-layout>
