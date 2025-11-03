@extends('dashboard.layout')

@section('title', 'Banners Management - Dashboard')

@section('content')
<h1 class="mb-4"><i class="fa fa-image"></i> Banner Management</h1>

<!-- Add New Banner Form -->
<div class="card mb-4">
    <div class="card-header">
        <h3>Add New Banner</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('banners.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="banner_position" class="form-label">Position <span class="text-danger">*</span></label>
                    <select class="form-control" id="banner_position" name="position" required>
                        <option value="">Select Position</option>
                        <option value="fashion">Fashion Section</option>
                        <option value="shop">Shop Page Banner</option>
                        <option value="about">About Page Banner</option>
                        <option value="contact">Contact Page Banner</option>
                    </select>
                    <small class="form-text text-muted">Each position can only have one banner</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="banner_order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="banner_order" name="order" value="0">
                </div>
                <div class="col-12 mb-3">
                    <label for="banner_image" class="form-label">Banner Image <span class="text-danger">*</span></label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="banner_image" name="image" required accept="image/*" onchange="previewImage(this, 'banner-preview-new')">
                        <div id="banner-preview-new" class="image-preview mt-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload an image file (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="banner_title" class="form-label">Title</label>
                    <textarea class="form-control" id="banner_title" name="title" rows="2" placeholder="e.g., Smart Watch For Your Hand"></textarea>
                    <small class="form-text text-muted">You can use line breaks for multi-line titles</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="banner_category" class="form-label">Category/Price</label>
                    <input type="text" class="form-control" id="banner_category" name="category" placeholder="e.g., From $29.00">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="banner_link" class="form-label">Link</label>
                    <input type="text" class="form-control" id="banner_link" name="link" placeholder="e.g., /shop or shop-left-sidebar.html">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="banner_button_text" class="form-label">Button Text</label>
                    <input type="text" class="form-control" id="banner_button_text" name="button_text" placeholder="e.g., Shop All Devices">
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="banner_is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="banner_is_active">
                            Active
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Banner</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Existing Banners List -->
<div class="card">
    <div class="card-header">
        <h3>Existing Banners</h3>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3"><i class="fa fa-info-circle"></i> Drag and drop rows to reorder banners</p>
        @if($banners->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                            <th>Position</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="banners-sortable">
                        @foreach($banners as $banner)
                            <tr data-id="{{ $banner->id }}" style="cursor: move;">
                                <td><i class="fa fa-grip-vertical text-muted"></i></td>
                                <td><strong>{{ ucfirst($banner->position) }}</strong></td>
                                <td>
                                    <div class="banner-image-preview">
                                        <img src="{{ $banner->image }}" alt="{{ $banner->title }}" style="max-width: 150px; max-height: 100px; height: auto; border: 1px solid #ddd; border-radius: 3px; padding: 3px; cursor: pointer;" onclick="showImageModal('{{ $banner->image }}', '{{ $banner->title ?? 'Banner Image' }}')">
                                    </div>
                                </td>
                                <td>{{ $banner->title ?? '-' }}</td>
                                <td>{{ $banner->category ?? '-' }}</td>
                                <td>
                                    @if($banner->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editBannerModal{{ $banner->id }}">Edit</button>
                                    <form method="POST" action="{{ route('banners.destroy', $banner->id) }}" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this banner?')">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Banner Modal -->
                            <div class="modal fade" id="editBannerModal{{ $banner->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Banner</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('banners.update', $banner->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="banner_position{{ $banner->id }}" class="form-label">Position <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="banner_position{{ $banner->id }}" name="position" required>
                                                            @if(in_array($banner->position, ['banner1', 'banner2', 'banner3']))
                                                                <option value="banner1" {{ $banner->position == 'banner1' ? 'selected' : '' }}>Banner 1 (Left Side)</option>
                                                                <option value="banner2" {{ $banner->position == 'banner2' ? 'selected' : '' }}>Banner 2 (Top Right)</option>
                                                                <option value="banner3" {{ $banner->position == 'banner3' ? 'selected' : '' }}>Banner 3 (Bottom Right)</option>
                                                            @endif
                                                            <option value="fashion" {{ $banner->position == 'fashion' ? 'selected' : '' }}>Fashion Section</option>
                                                            <option value="shop" {{ $banner->position == 'shop' ? 'selected' : '' }}>Shop Page Banner</option>
                                                            <option value="about" {{ $banner->position == 'about' ? 'selected' : '' }}>About Page Banner</option>
                                                            <option value="contact" {{ $banner->position == 'contact' ? 'selected' : '' }}>Contact Page Banner</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="banner_order{{ $banner->id }}" class="form-label">Order</label>
                                                        <input type="number" class="form-control" id="banner_order{{ $banner->id }}" name="order" value="{{ $banner->order }}">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="banner_image{{ $banner->id }}" class="form-label">Banner Image</label>
                                                        @if($banner->image)
                                                            <div class="mb-3">
                                                                <p class="text-muted mb-2"><strong>Current Image:</strong></p>
                                                                <div class="current-image-preview">
                                                                    <img src="{{ $banner->image }}" alt="Current banner" id="current-image-{{ $banner->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px; background: #f8f9fa;">
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-outline-primary btn-sm mb-2" for="banner_image{{ $banner->id }}">
                                                                <i class="fa fa-upload"></i> Replace Image
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="banner_image{{ $banner->id }}" name="image" accept="image/*" onchange="previewImage(this, 'banner-preview-{{ $banner->id }}', '{{ $banner->image ?? '' }}')">
                                                            <div id="banner-preview-{{ $banner->id }}" class="image-preview mt-3" style="display: none;">
                                                                <p class="text-success mb-2"><strong>New Image Preview:</strong></p>
                                                                <img src="" alt="New preview" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #28a745; border-radius: 5px; padding: 5px; background: #f8f9fa;">
                                                                <p class="text-muted mt-2"><small>The current image will be replaced when you save.</small></p>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted">Click "Replace Image" to upload a new image. Max size: 10MB</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="banner_title{{ $banner->id }}" class="form-label">Title</label>
                                                        <textarea class="form-control" id="banner_title{{ $banner->id }}" name="title" rows="2">{{ $banner->title }}</textarea>
                                                        <small class="form-text text-muted">You can use line breaks for multi-line titles</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="banner_category{{ $banner->id }}" class="form-label">Category/Price</label>
                                                        <input type="text" class="form-control" id="banner_category{{ $banner->id }}" name="category" value="{{ $banner->category }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="banner_link{{ $banner->id }}" class="form-label">Link</label>
                                                        <input type="text" class="form-control" id="banner_link{{ $banner->id }}" name="link" value="{{ $banner->link }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="banner_button_text{{ $banner->id }}" class="form-label">Button Text</label>
                                                        <input type="text" class="form-control" id="banner_button_text{{ $banner->id }}" name="button_text" value="{{ $banner->button_text }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-check mt-4">
                                                            <input class="form-check-input" type="checkbox" id="banner_is_active{{ $banner->id }}" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="banner_is_active{{ $banner->id }}">
                                                                Active
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Update Banner</button>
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
            <p class="text-muted">No banners found. Add your first banner above.</p>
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

        const bannersTable = document.getElementById('banners-sortable');
        if (bannersTable) {
            new Sortable(bannersTable, {
                handle: 'td:first-child, .fa-grip-vertical',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.modal',
                onEnd: function(evt) {
                    updateBannerOrder();
                }
            });
        }
    });

    function updateBannerOrder() {
        const rows = document.querySelectorAll('#banners-sortable tr');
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

        fetch('{{ route("banners.updateOrder") }}', {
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
                console.log('Banner order updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating banner order:', error);
        });
    }
</script>
@endsection
