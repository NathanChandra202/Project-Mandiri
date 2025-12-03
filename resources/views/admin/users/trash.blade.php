{{-- Ini kode yang sudah pakai style Bootstrap & card hitam --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold">
                Users Trash
            </h2>
            <div>
                <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">&larr; Back to All Users</a>
            </div>
        </div>
    </x-slot>

    {{-- INI BAGIAN PENTINGNYA, biar nggak putih --}}
    <div class="card bg-black text-white">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-dark table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-center">Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trashedUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ strtoupper($user->role) }}</span>
                            </td>
                            <td>
                                {{-- Tombol Restore --}}
                                <form action="{{ route('users.restore', $user->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                </form>

                                {{-- Tombol Hapus Permanen --}}
                                <form action="{{ route('users.forceDelete', $user->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete Permanently</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">Trash is empty.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($trashedUsers->hasPages())
                <div class="mt-3">{!! $trashedUsers->links('pagination::bootstrap-5') !!}</div>
            @endif

        </div>
    </div>
</x-app-layout>
