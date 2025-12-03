<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold">
                Manage Users
            </h2>
            {{-- Ganti bagian tombol di header dengan ini --}}
            <div>
                {{-- Ini Tombol Trash --}}
                <a href="{{ route('users.trash') }}" class="btn btn-warning btn-sm">
                    View Trash ({{ \App\Models\User::onlyTrashed()->count() }})
                </a>

                {{-- TOMBOL PDF BARU --}}
                <a href="{{ route('users.export-pdf') }}" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-pdf"></i> Export PDF
                </a>

                <a href="{{ route('users.export') }}" class="btn btn-success btn-sm">Export to Excel</a>
                <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Add New User</a>
            </div>
        </div>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            @if (session('success'))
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
                        {{-- HARUSNYA $users BUKAN $trashedUsers --}}
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="text-center">
                                    @if ($user->role == 'admin')
                                        <span class="badge bg-danger">{{ strtoupper($user->role) }}</span>
                                    @elseif($user->role == 'seller')
                                        <span class="badge bg-primary">{{ strtoupper($user->role) }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ strtoupper($user->role) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <form onsubmit="return confirm('Move this user to trash?');"
                                        action="{{ route('users.destroy', $user->id) }}" method="POST">
                                        <a href="{{ route('users.edit', $user->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{!! $users->links('pagination::bootstrap-5') !!}</div>
        </div>
    </div>
</x-app-layout>
