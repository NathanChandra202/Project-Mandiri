<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container">
            <div class="row g-4">
                {{-- Kolom Kiri --}}
                <div class="col-lg-8">
                    <div class="mb-4">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <div>
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-lg-4">
                     @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
