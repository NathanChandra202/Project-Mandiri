<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Add New Jenis
        </h2>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            <form action="{{ route('jenis.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('jenis.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</x-app-layout>
