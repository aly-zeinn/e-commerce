@extends('dashboard.layout')

@section('title', 'Categories Management - Dashboard')

@section('styles')
<style>
    /* Ensure all buttons in categories are always visible */
    .card-body .btn,
    .table td .btn,
    .table tbody tr .btn,
    .table tbody tr td .btn {
        opacity: 1 !important;
        visibility: visible !important;
        display: inline-block !important;
    }
    
    /* Ensure Add Category button is always visible */
    #category-add-form .btn,
    .card .card-body form .btn {
        opacity: 1 !important;
        visibility: visible !important;
        display: inline-block !important;
    }
    
    /* Override any hover-based hiding for table row buttons */
    .table tbody tr td .btn,
    .table tbody tr:hover td .btn,
    .table tbody tr td .btn:hover {
        opacity: 1 !important;
        visibility: visible !important;
    }
</style>
@endsection

@section('content')
<h1 class="mb-4"><i class="fa fa-folder"></i> Category Management</h1>

<!-- Add New Category Form -->
<div class="card mb-4">
    <div class="card-header">
        <h3>Add New Category</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="category_name" class="form-label">Category Name (English) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="category_name" name="name" required placeholder="e.g., Electronics">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_name_ar" class="form-label">Category Name (Arabic)</label>
                    <input type="text" class="form-control" id="category_name_ar" name="name_ar" placeholder="e.g., إلكترونيات" dir="rtl">
                </div>
                <div class="col-12 mb-3">
                    <label for="category_description" class="form-label">Description (English)</label>
                    <textarea class="form-control" id="category_description" name="description" rows="3" placeholder="Enter category description"></textarea>
                </div>
                <div class="col-12 mb-3">
                    <label for="category_description_ar" class="form-label">Description (Arabic)</label>
                    <textarea class="form-control" id="category_description_ar" name="description_ar" rows="3" placeholder="أدخل وصف الفئة" dir="rtl"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_slug" class="form-label">Slug</label>
                    <input type="text" class="form-control" id="category_slug" name="slug" placeholder="Auto-generated from name">
                    <small class="form-text text-muted">Leave empty to auto-generate from name</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="category_order" name="order" value="0">
                </div>
                <div class="col-12 mb-3">
                    <label for="category_image" class="form-label">Category Image (Optional)</label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="category_image" name="image" accept="image/*" onchange="previewImage(this, 'category-preview-new')">
                        <div id="category-preview-new" class="image-preview mt-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload an image file from your device (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="category_is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="category_is_active">
                            Active
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Category</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Existing Categories List -->
<div class="card">
    <div class="card-header">
        <h3>Existing Categories</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-3">
            <i class="fa fa-info-circle"></i> <strong>How to Edit:</strong> Click the "Edit All" button on any category row to edit all content, including text fields and images.
        </div>
        <p class="text-muted mb-3"><i class="fa fa-grip-vertical"></i> Drag and drop rows to reorder categories</p>
        @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                            <th>Order</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="categories-sortable">
                        @foreach($categories as $category)
                            <tr data-id="{{ $category->id }}">
                                <td><i class="fa fa-grip-vertical" style="cursor: move;"></i></td>
                                <td>{{ $category->order }}</td>
                                <td>
                                    @if($category->image)
                                        <img src="{{ $category->image }}" alt="{{ $category->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td>{{ $category->products->count() }}</td>
                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                        <i class="fa fa-edit"></i> Edit All
                                    </button>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category? Products in this category will be set to uncategorized.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Category Modal -->
                            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-labelledby="editCategoryModalLabel{{ $category->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="editCategoryModalLabel{{ $category->id }}">
                                                <i class="fa fa-edit"></i> Edit Category: {{ $category->name }}
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('categories.update', $category->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="edit_category_name{{ $category->id }}" class="form-label">Category Name (English) <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="edit_category_name{{ $category->id }}" name="name" value="{{ $category->name }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="edit_category_name_ar{{ $category->id }}" class="form-label">Category Name (Arabic)</label>
                                                        <input type="text" class="form-control" id="edit_category_name_ar{{ $category->id }}" name="name_ar" value="{{ $category->name_ar }}" dir="rtl">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="edit_category_description{{ $category->id }}" class="form-label">Description (English)</label>
                                                        <textarea class="form-control" id="edit_category_description{{ $category->id }}" name="description" rows="3">{{ $category->description }}</textarea>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="edit_category_description_ar{{ $category->id }}" class="form-label">Description (Arabic)</label>
                                                        <textarea class="form-control" id="edit_category_description_ar{{ $category->id }}" name="description_ar" rows="3" dir="rtl">{{ $category->description_ar }}</textarea>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="edit_category_slug{{ $category->id }}" class="form-label">Slug</label>
                                                        <input type="text" class="form-control" id="edit_category_slug{{ $category->id }}" name="slug" value="{{ $category->slug }}">
                                                        <small class="form-text text-muted">Leave empty to auto-generate from name</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="edit_category_order{{ $category->id }}" class="form-label">Order</label>
                                                        <input type="number" class="form-control" id="edit_category_order{{ $category->id }}" name="order" value="{{ $category->order }}">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Category Image</label>
                                                        @if($category->image)
                                                            <div class="mb-3 p-3 bg-light rounded">
                                                                <p class="mb-2 text-primary"><strong><i class="fa fa-image"></i> Current Category Image:</strong></p>
                                                                <div class="current-image-preview text-center">
                                                                    <img src="{{ $category->image }}" alt="Current category" id="current-category-image-{{ $category->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #28a745; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="mb-3 p-3 bg-light rounded text-center">
                                                                <p class="text-muted"><i class="fa fa-image"></i> No category image uploaded yet</p>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-success btn-lg w-100 mb-3" for="category_image{{ $category->id }}" style="cursor: pointer;">
                                                                <i class="fa fa-upload"></i> {{ $category->image ? 'Upload New Category Image from Device' : 'Upload Category Image from Device' }}
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="category_image{{ $category->id }}" name="image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this, 'category-preview-{{ $category->id }}', '{{ $category->image ?? '' }}')">
                                                            <div id="category-preview-{{ $category->id }}" class="image-preview mt-3 p-3 bg-light rounded" style="display: none;">
                                                                <p class="text-success mb-2"><strong><i class="fa fa-check-circle"></i> New Category Image Preview:</strong></p>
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
                                                            <input class="form-check-input" type="checkbox" id="category_is_active{{ $category->id }}" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} style="transform: scale(1.3);">
                                                            <label class="form-check-label" for="category_is_active{{ $category->id }}">
                                                                <strong>Active Status</strong> - Turn on/off to show/hide this category
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa fa-times"></i> Cancel</button>
                                                <button type="submit" class="btn btn-success btn-lg"><i class="fa fa-save"></i> Save All Changes</button>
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
            <p class="text-muted">No categories found. Add your first category above.</p>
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

        const categoriesTable = document.getElementById('categories-sortable');
        if (categoriesTable) {
            new Sortable(categoriesTable, {
                handle: 'td:first-child, .fa-grip-vertical',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.modal',
                onEnd: function(evt) {
                    updateCategoryOrder();
                }
            });
        }
    });

    function updateCategoryOrder() {
        const rows = document.querySelectorAll('#categories-sortable tr');
        const orders = [];
        rows.forEach((row, index) => {
            const id = row.getAttribute('data-id');
            if (id) {
                orders.push(id);
                const orderCell = row.querySelector('td:nth-child(2)');
                if (orderCell) {
                    orderCell.textContent = index + 1;
                }
            }
        });

        fetch('{{ route("categories.updateOrder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ orders: orders })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Category order updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating category order:', error);
        });
    }
</script>
@endsection

