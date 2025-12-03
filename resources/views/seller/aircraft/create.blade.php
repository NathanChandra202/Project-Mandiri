<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Add New Aircraft
        </h2>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            <form action="{{ route('aircraft.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    {{-- Kolom Kiri --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Aircraft Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                             @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenis_id" class="form-label">Jenis</label>
                            <select name="jenis_id" class="form-select">
                                @foreach ($jenis as $item)
                                    <option value="{{ $item->jenis_id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                             @error('jenis_id') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                             <select name="type" class="form-select">
                                <option value="Private">Private</option>
                                <option value="Commercial">Commercial</option>
                                <option value="Helicopter">Helicopter</option>
                            </select>
                            @error('type') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                             <label for="image_url" class="form-label">Aircraft Image</label>
                             <input class="form-control" type="file" name="image_url" required>
                             @error('image_url') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-md-6">
                         <div class="mb-3">
                            <label for="price" class="form-label">Price ($)</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="{{ old('price') }}" required>
                             @error('price') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" class="form-control" name="year" value="{{ old('year') }}" placeholder="Contoh: 2022" required>
                             @error('year') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="hours_flown" class="form-label">Hours Flown</label>
                            <input type="number" class="form-control" name="hours_flown" value="{{ old('hours_flown') }}" required>
                            @error('hours_flown') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" value="{{ old('location') }}" required>
                            @error('location') <div class="text-danger mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Submit Aircraft</button>
                    <a href="{{ route('aircraft.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
