@extends('dashboard.layout')

@section('title', 'Messages Management - Dashboard')

@section('content')
<h1 class="mb-4"><i class="fa fa-envelope"></i> Contact Messages</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Messages List -->
<div class="card">
    <div class="card-header">
        <h3>All Messages</h3>
    </div>
    <div class="card-body">
        @if($messages->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Received</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                            <tr class="{{ !$message->is_read ? 'table-warning' : '' }}">
                                <td><strong>{{ $message->name }}</strong></td>
                                <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                                <td>{{ $message->subject }}</td>
                                <td>{{ Str::limit($message->message, 100) }}</td>
                                <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    @if($message->is_read)
                                        <span class="badge bg-success">Read</span>
                                    @else
                                        <span class="badge bg-warning">Unread</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewMessageModal{{ $message->id }}">
                                            <i class="fa fa-eye"></i> View
                                        </button>
                                        @if(!$message->is_read)
                                            <form method="POST" action="{{ route('messages.markRead', $message->id) }}" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-check"></i> Mark Read
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('messages.destroy', $message->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- View Message Modal -->
                            <div class="modal fade" id="viewMessageModal{{ $message->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title"><i class="fa fa-envelope"></i> Message Details</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <strong><i class="fa fa-user"></i> Name:</strong>
                                                <p>{{ $message->name }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong><i class="fa fa-envelope"></i> Email:</strong>
                                                <p><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
                                            </div>
                                            <div class="mb-3">
                                                <strong><i class="fa fa-tag"></i> Subject:</strong>
                                                <p>{{ $message->subject }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong><i class="fa fa-comment"></i> Message:</strong>
                                                <p style="white-space: pre-wrap;">{{ $message->message }}</p>
                                            </div>
                                            <div class="mb-3">
                                                <strong><i class="fa fa-clock"></i> Received:</strong>
                                                <p>{{ $message->created_at->format('F d, Y \a\t H:i A') }}</p>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            @if(!$message->is_read)
                                                <form method="POST" action="{{ route('messages.markRead', $message->id) }}" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fa fa-check"></i> Mark as Read
                                                    </button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('messages.destroy', $message->id) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info text-center">
                <i class="fa fa-info-circle"></i> No messages received yet.
            </div>
        @endif
    </div>
</div>
@endsection





