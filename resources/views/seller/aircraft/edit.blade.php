<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Edit Aircraft
        </h2>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            <form action="{{ route('aircraft.update', $aircraft->aircraft_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    {{-- Kolom Kiri --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Aircraft Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name', $aircraft->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_id" class="form-label">Jenis</label>
                            <select name="jenis_id" class="form-select">
                                @foreach ($jenis as $item)
                                    <option value="{{ $item->jenis_id }}" {{ $aircraft->jenis_id == $item->jenis_id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                             <select name="type" class="form-select">
                                <option value="Private" {{ $aircraft->type == 'Private' ? 'selected' : '' }}>Private</option>
                                <option value="Commercial" {{ $aircraft->type == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                <option value="Helicopter" {{ $aircraft->type == 'Helicopter' ? 'selected' : '' }}>Helicopter</option>
                            </select>
                        </div>

                        <div class="mb-3">
                             <label for="image_url" class="form-label">New Aircraft Image (Optional)</label>
                             <input class="form-control" type="file" name="image_url">
                             <small class="text-muted">Current Image:</small><br>
                             <img src="{{ asset('storage/aircrafts/'.$aircraft->image_url) }}" alt="Current Image" class="img-thumbnail mt-2" width="150">
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-md-6">
                         <div class="mb-3">
                            <label for="price" class="form-label">Price ($)</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="{{ old('price', $aircraft->price) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" class="form-control" name="year" value="{{ old('year', $aircraft->year) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="hours_flown" class="form-label">Hours Flown</label>
                            <input type="number" class="form-control" name="hours_flown" value="{{ old('hours_flown', $aircraft->hours_flown) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" class="form-control" name="location" value="{{ old('location', $aircraft->location) }}" required>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Update Aircraft</button>
                    <a href="{{ route('aircraft.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
