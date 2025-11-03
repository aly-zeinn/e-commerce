@extends('dashboard.layout')

@section('title', 'Sliders Management - Dashboard')

@section('content')
<h1 class="mb-4"><i class="fa fa-sliders"></i> Slider Management</h1>

<!-- Add New Slider Form -->
<div class="card mb-4">
    <div class="card-header">
        <h3>Add New Slider</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('sliders.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" class="form-control" id="category" name="category" placeholder="e.g., Welcome To Hmart">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="order" name="order" value="0">
                </div>
                <div class="col-12 mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="title" name="title" rows="3" required placeholder="Your Home Smart Devices & Best Solution"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="button_text" class="form-label">Button Text</label>
                    <input type="text" class="form-control" id="button_text" name="button_text" placeholder="e.g., Shop All Devices">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="button_link" class="form-label">Button Link</label>
                    <input type="text" class="form-control" id="button_link" name="button_link" placeholder="e.g., /shop or shop-left-sidebar.html">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="background_image" class="form-label">Background Image</label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="background_image" name="background_image" accept="image/*" onchange="previewImage(this, 'slider-bg-preview-new')">
                        <div id="slider-bg-preview-new" class="image-preview mt-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 100%; max-height: 200px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload an image file (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="inner_image" class="form-label">Inner Image</label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="inner_image" name="inner_image" accept="image/*" onchange="previewImage(this, 'slider-inner-preview-new')">
                        <div id="slider-inner-preview-new" class="image-preview mt-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 100%; max-height: 200px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload an image file (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">
                            Active
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Slider</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Existing Sliders List -->
<div class="card">
    <div class="card-header">
        <h3>Existing Sliders</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-3">
            <i class="fa fa-info-circle"></i> <strong>How to Edit:</strong> Click the "Edit All" button on any slider row to edit all content, including text fields and images. You can upload new images from your device to replace existing ones.
        </div>
        <p class="text-muted mb-3"><i class="fa fa-grip-vertical"></i> Drag and drop rows to reorder sliders</p>
        @if($sliders->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                            <th>Order</th>
                            <th>Category</th>
                            <th>Title</th>
                            <th>Images</th>
                            <th>Button Text</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sliders-sortable">
                        @foreach($sliders as $slider)
                            <tr data-id="{{ $slider->id }}" style="cursor: move;">
                                <td><i class="fa fa-grip-vertical text-muted"></i></td>
                                <td>{{ $slider->order }}</td>
                                <td>{{ $slider->category ?? '-' }}</td>
                                <td>{{ Str::limit($slider->title, 50) }}</td>
                                <td>
                                    <div class="slider-images-preview d-flex gap-2">
                                        @if($slider->background_image)
                                            <img src="{{ $slider->background_image }}" alt="Background" style="max-width: 60px; max-height: 40px; height: auto; border: 1px solid #ddd; border-radius: 3px; padding: 2px; cursor: pointer;" onclick="showImageModal('{{ $slider->background_image }}', 'Background Image')" title="Background Image">
                                        @endif
                                        @if($slider->inner_image)
                                            <img src="{{ $slider->inner_image }}" alt="Inner" style="max-width: 60px; max-height: 40px; height: auto; border: 1px solid #ddd; border-radius: 3px; padding: 2px; cursor: pointer;" onclick="showImageModal('{{ $slider->inner_image }}', 'Inner Image')" title="Inner Image">
                                        @endif
                                        @if(!$slider->background_image && !$slider->inner_image)
                                            <span class="text-muted">No images</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $slider->button_text ?? '-' }}</td>
                                <td>
                                    @if($slider->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $slider->id }}">
                                        <i class="fa fa-edit"></i> Edit All
                                    </button>
                                    <form method="POST" action="{{ route('sliders.destroy', $slider->id) }}" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this slider? All images and content will be permanently removed.')">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $slider->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title"><i class="fa fa-edit"></i> Edit Slider - All Fields</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('sliders.update', $slider->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                                                <div class="alert alert-info">
                                                    <i class="fa fa-info-circle"></i> <strong>Edit all fields below:</strong> You can modify text content and upload new images from your device. Images will be replaced when you save.
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="category{{ $slider->id }}" class="form-label"><strong>Category</strong></label>
                                                        <input type="text" class="form-control" id="category{{ $slider->id }}" name="category" value="{{ $slider->category }}" placeholder="e.g., Welcome To Hmart">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="order{{ $slider->id }}" class="form-label"><strong>Order</strong></label>
                                                        <input type="number" class="form-control" id="order{{ $slider->id }}" name="order" value="{{ $slider->order }}" placeholder="Display order">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="title{{ $slider->id }}" class="form-label"><strong>Title</strong> <span class="text-danger">*</span></label>
                                                        <textarea class="form-control" id="title{{ $slider->id }}" name="title" rows="4" required placeholder="Enter slider title text">{{ $slider->title }}</textarea>
                                                        <small class="form-text text-muted">You can use line breaks for multi-line titles</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="button_text{{ $slider->id }}" class="form-label"><strong>Button Text</strong></label>
                                                        <input type="text" class="form-control" id="button_text{{ $slider->id }}" name="button_text" value="{{ $slider->button_text }}" placeholder="e.g., Shop All Devices">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="button_link{{ $slider->id }}" class="form-label"><strong>Button Link</strong></label>
                                                        <input type="text" class="form-control" id="button_link{{ $slider->id }}" name="button_link" value="{{ $slider->button_link }}" placeholder="e.g., /shop or shop-left-sidebar.html">
                                                    </div>
                                                    <div class="col-12 mb-4">
                                                        <hr>
                                                        <h6 class="mb-3"><i class="fa fa-image"></i> <strong>Image Management</strong></h6>
                                                        <p class="text-muted">Upload new images from your device to replace existing ones. Supported formats: JPG, PNG, GIF, WEBP (Max 10MB each)</p>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <label for="background_image{{ $slider->id }}" class="form-label"><strong>Background Image</strong></label>
                                                        @if($slider->background_image)
                                                            <div class="mb-3 p-3 bg-light rounded">
                                                                <p class="mb-2 text-primary"><strong><i class="fa fa-image"></i> Current Background Image:</strong></p>
                                                                <div class="current-image-preview text-center">
                                                                    <img src="{{ $slider->background_image }}" alt="Current background" id="current-bg-image-{{ $slider->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #007bff; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="mb-3 p-3 bg-light rounded text-center">
                                                                <p class="text-muted"><i class="fa fa-image"></i> No background image uploaded yet</p>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-primary btn-lg w-100 mb-3" for="background_image{{ $slider->id }}" style="cursor: pointer;">
                                                                <i class="fa fa-upload"></i> {{ $slider->background_image ? 'Upload New Background Image from Device' : 'Upload Background Image from Device' }}
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="background_image{{ $slider->id }}" name="background_image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this, 'slider-bg-preview-{{ $slider->id }}', '{{ $slider->background_image ?? '' }}')">
                                                            <div id="slider-bg-preview-{{ $slider->id }}" class="image-preview mt-3 p-3 bg-light rounded" style="display: none;">
                                                                <p class="text-success mb-2"><strong><i class="fa fa-check-circle"></i> New Background Image Preview:</strong></p>
                                                                <div class="text-center">
                                                                    <img src="" alt="New preview" style="max-width: 100%; max-height: 300px; height: auto; border: 3px solid #28a745; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                                <p class="text-success mt-2 text-center"><small><i class="fa fa-info-circle"></i> The current image will be replaced when you save.</small></p>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted d-block mt-2"><i class="fa fa-info-circle"></i> Select an image file from your device. Formats: JPG, PNG, GIF, WEBP - Max size: 10MB</small>
                                                    </div>
                                                    <div class="col-md-6 mb-4">
                                                        <label for="inner_image{{ $slider->id }}" class="form-label"><strong>Inner Image</strong></label>
                                                        @if($slider->inner_image)
                                                            <div class="mb-3 p-3 bg-light rounded">
                                                                <p class="mb-2 text-primary"><strong><i class="fa fa-image"></i> Current Inner Image:</strong></p>
                                                                <div class="current-image-preview text-center">
                                                                    <img src="{{ $slider->inner_image }}" alt="Current inner" id="current-inner-image-{{ $slider->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #007bff; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="mb-3 p-3 bg-light rounded text-center">
                                                                <p class="text-muted"><i class="fa fa-image"></i> No inner image uploaded yet</p>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-primary btn-lg w-100 mb-3" for="inner_image{{ $slider->id }}" style="cursor: pointer;">
                                                                <i class="fa fa-upload"></i> {{ $slider->inner_image ? 'Upload New Inner Image from Device' : 'Upload Inner Image from Device' }}
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="inner_image{{ $slider->id }}" name="inner_image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this, 'slider-inner-preview-{{ $slider->id }}', '{{ $slider->inner_image ?? '' }}')">
                                                            <div id="slider-inner-preview-{{ $slider->id }}" class="image-preview mt-3 p-3 bg-light rounded" style="display: none;">
                                                                <p class="text-success mb-2"><strong><i class="fa fa-check-circle"></i> New Inner Image Preview:</strong></p>
                                                                <div class="text-center">
                                                                    <img src="" alt="New preview" style="max-width: 100%; max-height: 300px; height: auto; border: 3px solid #28a745; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                                <p class="text-success mt-2 text-center"><small><i class="fa fa-info-circle"></i> The current image will be replaced when you save.</small></p>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted d-block mt-2"><i class="fa fa-info-circle"></i> Select an image file from your device. Formats: JPG, PNG, GIF, WEBP - Max size: 10MB</small>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <hr>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" id="is_active{{ $slider->id }}" name="is_active" value="1" {{ $slider->is_active ? 'checked' : '' }} style="transform: scale(1.3);">
                                                            <label class="form-check-label" for="is_active{{ $slider->id }}">
                                                                <strong>Active Status</strong> - Turn on/off to show/hide this slider
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                                <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-save"></i> Save All Changes</button>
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
            <p class="text-muted">No sliders found. Add your first slider above.</p>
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

        const slidersTable = document.getElementById('sliders-sortable');
        if (slidersTable) {
            new Sortable(slidersTable, {
                handle: 'td:first-child, .fa-grip-vertical',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.modal',
                onEnd: function(evt) {
                    updateSliderOrder();
                }
            });
        }
    });

    function updateSliderOrder() {
        const rows = document.querySelectorAll('#sliders-sortable tr');
        const order = [];
        rows.forEach((row, index) => {
            const id = row.getAttribute('data-id');
            if (id) {
                order.push({
                    id: id,
                    order: index + 1
                });
                const orderCell = row.querySelector('td:nth-child(2)');
                if (orderCell) {
                    orderCell.textContent = index + 1;
                }
            }
        });

        fetch('{{ route("sliders.updateOrder") }}', {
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
                console.log('Slider order updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating slider order:', error);
        });
    }
</script>
@endsection
