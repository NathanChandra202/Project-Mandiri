<x-app-layout>
    <x-slot name="header"><h2 class="h4 font-weight-bold">Edit User</h2></x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="buyer" @if($user->role == 'buyer') selected @endif>Buyer</option>
                        <option value="seller" @if($user->role == 'seller') selected @endif>Seller</option>
                        <option value="admin" @if($user->role == 'admin') selected @endif>Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>
