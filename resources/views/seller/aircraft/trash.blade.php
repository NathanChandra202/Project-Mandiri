<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold">
                Trashed Aircraft
            </h2>
            <a href="{{ route('aircraft.index') }}" class="btn btn-outline-secondary">
                &larr; Back to Aircraft List
            </a>
        </div>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-header">
            <span>Data pesawat yang telah dihapus</span>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Deleted At</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aircrafts as $aircraft)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ asset('storage/aircrafts/'.$aircraft->image_url) }}" alt="{{ $aircraft->name }}" width="100" class="img-thumbnail bg-dark border-secondary">
                            </td>
                            <td>{{ $aircraft->name }}</td>
                            <td>{{ $aircraft->deleted_at->format('d M Y, H:i') }}</td>
                            <td class="text-center">
                                {{-- Tombol Restore --}}
                                <a href="{{ route('aircraft.restore', $aircraft->aircraft_id) }}" class="btn btn-success btn-sm me-2">
                                    Restore
                                </a>

                                {{-- Tombol Hapus Permanen --}}
                                <form action="{{ route('aircraft.forceDelete', $aircraft->aircraft_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this permanently? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete Permanently
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                The trash is empty.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {!! $aircrafts->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>
</x-app-layout>
