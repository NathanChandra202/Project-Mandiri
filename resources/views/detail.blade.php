{{-- resources/views/detail.blade.php --}}
<x-app-layout>
    <div class="container my-5">


        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- n
    ampilin error validasi kalo ada --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Whoops!</strong> There were some problems with your input.
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif



        <div class="card bg-black border-secondary">
            <div class="row g-0">
                <div class="col-md-6">
                    <img src="{{ asset('storage/aircrafts/'.$aircraft->image_url) }}" class="img-fluid rounded-start w-100" alt="{{ $aircraft->name }}">
                </div>
                <div class="col-md-6">
                    <div class="card-body">
                        <h2 class="card-title">{{ $aircraft->name }}</h2>
                        <h3 class="text-primary">${{ number_format($aircraft->price, 2) }}</h3>
                        <p class="text-muted">Seller: {{ $aircraft->seller->name }}</p>
                        <hr>
                        <h5>Specifications</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item bg-transparent text-white"><strong>Type:</strong> {{ $aircraft->type }} ({{ $aircraft->jenis->name }})</li>
                            <li class="list-group-item bg-transparent text-white"><strong>Year:</strong> {{ $aircraft->year }}</li>
                            <li class="list-group-item bg-transparent text-white"><strong>Hours Flown:</strong> {{ $aircraft->hours_flown }} hours</li>
                            <li class="list-group-item bg-transparent text-white"><strong>Location:</strong> {{ $aircraft->location }}</li>
                        </ul>
                        <hr>


                        <div class="mt-4">
                            <h5>Contact Seller</h5>
                            <form action="{{ route('transaction.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="aircraft_id" value="{{ $aircraft->aircraft_id }}">

            
                                <div class="mb-3">
                                    <label for="cara_bayar_id" class="form-label">Payment Method:</label>
                                    <select name="cara_bayar_id" id="cara_bayar_id" class="form-select" required>
                                        <option value="" disabled selected> Select Payment Method</option>
                                        @foreach ($caraBayarOptions as $caraBayar)
                                            <option value="{{ $caraBayar->cara_bayar_id }}">{{ $caraBayar->method }}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="mb-3">
                                    <label for="message" class="form-label">Your Message:</label>
                                    <textarea name="message" id="message" rows="4" class="form-control" placeholder="I am interested in this aircraft..." required>{{ old('message') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Send Inquiry</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
