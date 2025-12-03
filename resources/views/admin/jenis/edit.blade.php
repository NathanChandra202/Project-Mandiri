<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Edit Jenis
        </h2>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            <form action="{{ route('jenis.update', $jeni->jenis_id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ $jeni->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $jeni->description }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('jenis.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</x-app-layout>
