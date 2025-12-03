<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .status-badge {
            padding: 0.35em 0.65em; font-size: .75em; font-weight: 700; line-height: 1;
            color: #fff; text-align: center; white-space: nowrap; vertical-align: baseline;
            border-radius: 0.375rem; text-transform: capitalize;
        }
        .status-contacted { background-color: rgba(13, 110, 253, 0.5); border: 1px solid rgba(13, 110, 253, 0.8); }
        .status-pending { background-color: rgba(255, 193, 7, 0.5); border: 1px solid rgba(255, 193, 7, 0.8); }
        .status-closed { background-color: rgba(108, 117, 125, 0.5); border: 1px solid rgba(108, 117, 125, 0.8); }

        .table > tbody > tr > * { vertical-align: middle; }

        .btn-action { background-color: transparent; border: none; color: #adb5bd; }
        .btn-action:hover, .btn-action:focus { background-color: rgba(255, 255, 255, 0.1); color: #fff; }

        /* Style untuk modal gelap */
        .modal-content {
            background-color: #212529;
            border: 1px solid #444;
        }
        .modal-header {
            border-bottom: 1px solid #444;
        }
        .danger-zone {
            border: 1px solid rgba(220, 53, 69, 0.5);
            border-radius: 0.5rem;
            margin-top: 1.5rem;
        }
    </style>

    <x-slot name="header">
        <h2 class="h4 font-weight-bold">Customer Inquiries</h2>
    </x-slot>

    <div class="card" style="background-color: #161a1d; border: 1px solid #333;">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Buyer</th>
                            <th>Aircraft</th>
                            <th style="width: 30%;">Message</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inquiries as $inquiry)
                        <tr>
                            <td>{{ $inquiry->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="fw-bold">{{ $inquiry->buyer->name }}</div>
                                <div class="small text-white-50">{{ $inquiry->buyer->email }}</div>
                            </td>
                            <td>{{ $inquiry->aircraft->name }}</td>
                            <td class="text-white-50">{{ Str::limit($inquiry->message, 80) }}</td>
                            <td>
                                <span class="status-badge status-{{ $inquiry->status }}">
                                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> {{ $inquiry->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-action"
                                        data-bs-toggle="modal"
                                        data-bs-target="#actionModal-{{ $inquiry->transaction_id }}">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="actionModal-{{ $inquiry->transaction_id }}" tabindex="-1" aria-labelledby="actionModalLabel-{{ $inquiry->transaction_id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content text-white">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="actionModalLabel-{{ $inquiry->transaction_id }}">
                                            Manage Inquiry: {{ $inquiry->aircraft->name }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="small text-white-50">From: {{ $inquiry->buyer->name }}</p>

                                        <h6>Change Status</h6>
                                        <div class="d-grid gap-2">
                                            <form action="{{ route('inquiries.updateStatus', $inquiry->transaction_id) }}" method="POST">
                                                @csrf @method('PATCH') <input type="hidden" name="status" value="contacted">
                                                <button type="submit" class="btn btn-outline-primary w-100 @if($inquiry->status == 'contacted') active @endif">Mark as Contacted</button>
                                            </form>
                                            <form action="{{ route('inquiries.updateStatus', $inquiry->transaction_id) }}" method="POST">
                                                @csrf @method('PATCH') <input type="hidden" name="status" value="pending">
                                                <button type="submit" class="btn btn-outline-warning w-100 @if($inquiry->status == 'pending') active @endif">Mark as Pending</button>
                                            </form>
                                            <form action="{{ route('inquiries.updateStatus', $inquiry->transaction_id) }}" method="POST">
                                                @csrf @method('PATCH') <input type="hidden" name="status" value="closed">
                                                <button type="submit" class="btn btn-outline-secondary w-100 @if($inquiry->status == 'closed') active @endif">Mark as Closed</button>
                                            </form>
                                        </div>

                                        <div class="danger-zone p-3">
                                            <h6 class="text-danger">Danger Zone</h6>
                                            <p class="small text-white-50">This action cannot be undone.</p>
                                            <form action="{{ route('inquiries.destroy', $inquiry->transaction_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this inquiry?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger w-100">Delete Inquiry</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">You have no inquiries yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
