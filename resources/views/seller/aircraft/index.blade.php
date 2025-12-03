<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .aircraft-card {
            background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
            border: 1px solid #333;
            border-radius: 12px;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .aircraft-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        .aircraft-card-img-container {
            height: 220px;
            background-color: #111;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .aircraft-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-bottom: 1px solid #333;
        }
        .aircraft-card .card-body {
            position: relative;
        }
        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0d6efd;
        }
        .type-badge {
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Menu aksi (kebab menu) */
        .action-menu-container {
            position: absolute;
            top: 1rem;
            right: 1rem;
        }
        .btn-action {
            background-color: rgba(0,0,0,0.3);
            border: none;
            color: #adb5bd;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-action:hover, .btn-action:focus {
            background-color: rgba(0,0,0,0.6);
            color: #fff;
        }
        .btn-action::after {
            display: none;
        }
    </style>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 font-weight-bold mb-0">
                My Aircraft Listings
            </h2>
            <div>
                <a href="{{ route('aircraft.trash') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-trash3 me-1"></i> View Trash</a>
                <a href="{{ route('aircraft.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i> Add New Aircraft</a>
            </div>
        </div>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse ($aircrafts as $aircraft)
            <div class="col-md-6 col-lg-4">
                <div class="aircraft-card">
                    <div class="aircraft-card-img-container">
                        <img src="{{ asset('storage/aircrafts/'.$aircraft->image_url) }}" alt="{{ $aircraft->name }}">
                    </div>
                    <div class="card-body p-4">

                        <div class="action-menu-container dropdown">
                            <button class="btn dropdown-toggle btn-action" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical fs-5"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('aircraft.edit', $aircraft->aircraft_id) }}">
                                        <i class="bi bi-pencil-square me-2"></i> Edit Listing
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('aircraft.destroy', $aircraft->aircraft_id) }}" method="POST" onsubmit="return confirm('This will move the item to trash. Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-trash-fill me-2"></i> Move to Trash
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>

                        <span class="badge bg-secondary type-badge mb-2">{{ $aircraft->type }}</span>
                        <h5 class="card-title text-white mb-2">{{ $aircraft->name }}</h5>
                        <p class="price-tag">${{ number_format($aircraft->price, 0, ',', '.') }}</p>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 my-5 bg-dark rounded">
                    <i class="bi bi-airplane-engines-fill" style="font-size: 4rem; color: #444;"></i>
                    <h4 class="mt-3">No Aircraft Listed Yet</h4>
                    <p class="text-white-50">Click the button below to get started.</p>
                    <a href="{{ route('aircraft.create') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle me-1"></i> List Your First Aircraft
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Link Paginasi --}}
    @if ($aircrafts->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {!! $aircrafts->links('pagination::bootstrap-5-dark') !!}
        </div>
    @endif
</x-app-layout>
