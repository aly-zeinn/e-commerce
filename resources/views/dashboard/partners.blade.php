@extends('dashboard.layout')

@section('title', 'Partners Management - Dashboard')

@section('content')
<h1 class="mb-4"><i class="fa fa-handshake-o"></i> Partners (Clients) Management</h1>

<!-- Add New Partner Form -->
<div class="card mb-4">
    <div class="card-header">
        <h3>Add New Partner</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('partners.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="partner_name" class="form-label">Partner Name</label>
                    <input type="text" class="form-control" id="partner_name" name="name" placeholder="e.g., Company Name">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="partner_order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="partner_order" name="order" value="0">
                </div>
                <div class="col-12 mb-3">
                    <label for="partner_image" class="form-label">Partner Logo <span class="text-danger">*</span></label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="partner_image" name="image" required accept="image/*" onchange="previewImage(this, 'partner-preview-new')">
                        <div id="partner-preview-new" class="image-preview mt-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload a logo file (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="partner_link" class="form-label">Link</label>
                    <input type="text" class="form-control" id="partner_link" name="link" placeholder="e.g., https://company.com">
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="partner_is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="partner_is_active">
                            Active
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Partner</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Existing Partners List -->
<div class="card">
    <div class="card-header">
        <h3>Existing Partners</h3>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3"><i class="fa fa-info-circle"></i> Drag and drop rows to reorder partners</p>
        @if($partners->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Link</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="partners-sortable">
                        @foreach($partners as $partner)
                            <tr data-id="{{ $partner->id }}" style="cursor: move;">
                                <td><i class="fa fa-grip-vertical text-muted"></i></td>
                                <td>
                                    <div class="partner-image-preview">
                                        <img src="{{ $partner->image }}" alt="{{ $partner->name ?? 'Partner Logo' }}" style="max-width: 150px; max-height: 100px; height: auto; border: 1px solid #ddd; border-radius: 3px; padding: 3px; cursor: pointer;" onclick="showImageModal('{{ $partner->image }}', '{{ $partner->name ?? 'Partner Logo' }}')">
                                    </div>
                                </td>
                                <td>{{ $partner->name ?? '-' }}</td>
                                <td>{{ $partner->link ?? '-' }}</td>
                                <td>
                                    @if($partner->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPartnerModal{{ $partner->id }}">Edit</button>
                                    <form method="POST" action="{{ route('partners.destroy', $partner->id) }}" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this partner?')">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Partner Modal -->
                            <div class="modal fade" id="editPartnerModal{{ $partner->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Partner</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('partners.update', $partner->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="partner_name{{ $partner->id }}" class="form-label">Partner Name</label>
                                                        <input type="text" class="form-control" id="partner_name{{ $partner->id }}" name="name" value="{{ $partner->name }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="partner_order{{ $partner->id }}" class="form-label">Order</label>
                                                        <input type="number" class="form-control" id="partner_order{{ $partner->id }}" name="order" value="{{ $partner->order }}">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="partner_image{{ $partner->id }}" class="form-label">Partner Logo</label>
                                                        @if($partner->image)
                                                            <div class="mb-3">
                                                                <p class="text-muted mb-2"><strong>Current Image:</strong></p>
                                                                <div class="current-image-preview">
                                                                    <img src="{{ $partner->image }}" alt="Current partner" id="current-image-{{ $partner->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px; background: #f8f9fa;">
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-outline-primary btn-sm mb-2" for="partner_image{{ $partner->id }}">
                                                                <i class="fa fa-upload"></i> Replace Image
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="partner_image{{ $partner->id }}" name="image" accept="image/*" onchange="previewImage(this, 'partner-preview-{{ $partner->id }}', '{{ $partner->image ?? '' }}')">
                                                            <div id="partner-preview-{{ $partner->id }}" class="image-preview mt-3" style="display: none;">
                                                                <p class="text-success mb-2"><strong>New Image Preview:</strong></p>
                                                                <img src="" alt="New preview" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #28a745; border-radius: 5px; padding: 5px; background: #f8f9fa;">
                                                                <p class="text-muted mt-2"><small>The current image will be replaced when you save.</small></p>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted">Click "Replace Image" to upload a new image. Max size: 10MB</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="partner_link{{ $partner->id }}" class="form-label">Link</label>
                                                        <input type="text" class="form-control" id="partner_link{{ $partner->id }}" name="link" value="{{ $partner->link }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-check mt-4">
                                                            <input class="form-check-input" type="checkbox" id="partner_is_active{{ $partner->id }}" name="is_active" value="1" {{ $partner->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="partner_is_active{{ $partner->id }}">
                                                                Active
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Update Partner</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">No partners found. Add your first partner above.</p>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Sortable === 'undefined') {
            console.error('SortableJS library is not loaded');
            return;
        }

        const partnersTable = document.getElementById('partners-sortable');
        if (partnersTable) {
            new Sortable(partnersTable, {
                handle: 'td:first-child, .fa-grip-vertical',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.modal',
                onEnd: function(evt) {
                    updatePartnerOrder();
                }
            });
        }
    });

    function updatePartnerOrder() {
        const rows = document.querySelectorAll('#partners-sortable tr');
        const order = [];
        rows.forEach((row, index) => {
            const id = row.getAttribute('data-id');
            if (id) {
                order.push({
                    id: id,
                    order: index + 1
                });
            }
        });

        fetch('{{ route("partners.updateOrder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order: order })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Partner order updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating partner order:', error);
        });
    }
</script>
@endsection





