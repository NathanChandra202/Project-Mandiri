<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            Monitor Transactions
        </h2>
    </x-slot>

    <div class="card bg-black text-white">
        <div class="card-body">
            <div class="table-responsive">

                {{-- UBAH: 'table-striped' dihilangkan. Polos lebih elegan. --}}
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 15%;">Date</th>
                            <th style="width: 15%;">Buyer</th>
                            <th style="width: 20%;">Aircraft</th>
                            <th style="width: 15%;">Seller</th>
                            <th class="text-center" style="width: 10%;">Status</th>
                            <th style="width: 25%;">Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                        <tr>
                            {{-- UBAH: 'text-muted' jadi 'text-white-50' (lebih pas di dark mode) --}}
                            <td>
                                <small class="text-white-50">{{ $transaction->created_at->format('d M Y') }}</small>
                                <br>
                                <small class="text-white-50">{{ $transaction->created_at->format('H:i') }}</small>
                            </td>

                            {{-- UBAH: 'strong' dihilangkan --}}
                            <td>
                                {{ $transaction->buyer->name }}
                            </td>

                            <td>{{ $transaction->aircraft->name }}</td>

                            {{-- UBAH: 'strong' dihilangkan --}}
                            <td>
                                {{ $transaction->aircraft->seller->name }}
                            </td>

                            <td class="text-center">
                                @switch($transaction->status)
                                    @case('pending')
                                        <span class="badge bg-warning text-dark">{{ ucfirst($transaction->status) }}</span>
                                        @break
                                    @case('contacted')
                                        <span class="badge bg-info">{{ ucfirst($transaction->status) }}</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-success">{{ ucfirst($transaction->status) }}</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">{{ ucfirst($transaction->status) }}</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                                @endswitch
                            </td>

                            {{-- UBAH: 'text-muted' jadi 'text-white-50' --}}
                            <td>
                                <small class="text-white-50 fst-italic">
                                    {{ Str::limit($transaction->message, 50, '...') }}
                                </small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No transactions have been made yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

             {{-- Link Pagination --}}
            <div class="mt-3">
                {!! $transactions->links('pagination::bootstrap-5') !!}
            </div>
        </div>
    </div>
</x-app-layout> 
