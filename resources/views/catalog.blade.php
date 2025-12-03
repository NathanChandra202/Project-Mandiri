{{-- resources/views/catalog.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Aircraft Catalog
        </h2>
    </x-slot>

    <div class="row">
        @forelse ($aircrafts as $item)
            <div class="col-md-4 mb-4">
                <div class="card bg-black border-secondary h-100">
                    <img src="{{ asset('storage/aircrafts/'.$item->image_url) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $item->name }}</h5>
                        <p class="card-text text-muted">{{ $item->location }}</p>
                        <h6 class="card-subtitle mb-2 text-primary">${{ number_format($item->price, 2) }}</h6>
                        <a href="{{ route('catalog.show', $item->aircraft_id) }}" class="btn btn-outline-primary mt-auto">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">
                    No aircraft available for sale at the moment.
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {!! $aircrafts->links('pagination::bootstrap-5') !!}
    </div>

</x-app-layout>
