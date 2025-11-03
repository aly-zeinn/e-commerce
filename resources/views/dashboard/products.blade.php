@extends('dashboard.layout')

@section('title', 'Products Management - Dashboard')

@section('content')
<h1 class="mb-4"><i class="fa fa-shopping-bag"></i> Product Management</h1>

<!-- Add New Product Form -->
<div class="card mb-4">
    <div class="card-header">
        <h3>Add New Product</h3>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="fa fa-exclamation-triangle"></i> Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" onsubmit="return reorderFilesBeforeSubmit(this, 'images')">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="product_name" class="form-label">Product Name (English) <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="product_name" name="name" required placeholder="e.g., Modern Smart Phone">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_name_ar" class="form-label">Product Name (Arabic)</label>
                    <input type="text" class="form-control" id="product_name_ar" name="name_ar" placeholder="e.g., هاتف ذكي عصري" dir="rtl">
                </div>
                <div class="col-12 mb-3">
                    <label for="product_description" class="form-label">Description (English)</label>
                    <textarea class="form-control" id="product_description" name="description" rows="4" placeholder="Enter product description"></textarea>
                </div>
                <div class="col-12 mb-3">
                    <label for="product_description_ar" class="form-label">Description (Arabic)</label>
                    <textarea class="form-control" id="product_description_ar" name="description_ar" rows="4" placeholder="أدخل وصف المنتج" dir="rtl"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_sku" class="form-label">SKU</label>
                    <input type="text" class="form-control" id="product_sku" name="sku" placeholder="e.g., Ch-256xl">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_category_id" class="form-label">Category</label>
                    <select class="form-control" id="product_category_id" name="category_id">
                        <option value="">-- Select Category (Optional) --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">You can also type a category name in the legacy field below</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_category" class="form-label">Category (Legacy - Text Field)</label>
                    <input type="text" class="form-control" id="product_category" name="category" placeholder="e.g., Electronics, Smart Devices">
                    <small class="form-text text-muted">This is a legacy field. Use the dropdown above to assign to a category.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="product_order" name="order" value="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_image" class="form-label">Product Image <span class="text-danger">*</span></label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="product_image" name="image" required accept="image/*" onchange="previewImageWithRequired(this, 'product-preview-new')">
                        <div id="product-preview-new" class="image-preview mt-3" style="display: none; position: relative;">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" onclick="cancelImagePreview('product_image', 'product-preview-new')" style="z-index: 10;" title="Remove Image">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                            <img src="" alt="Preview" style="max-width: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload an image file from your device (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="product_pdf" class="form-label">Product PDF (Optional)</label>
                    <input type="file" class="form-control" id="product_pdf" name="pdf" accept="application/pdf">
                    <small class="form-text text-muted">Upload a PDF file (e.g., manual, brochure) - Max size: 50MB</small>
                </div>
                <div class="col-12 mb-3">
                    <label for="product_images" class="form-label">Additional Product Images (Optional - Unlimited)</label>
                    <div class="alert alert-info mb-3">
                        <i class="fa fa-info-circle"></i> <strong>You can add unlimited images!</strong> Select as many images as you want in a single upload, or add more later by editing the product.
                    </div>
                    <input type="file" class="form-control" id="product_images" name="images[]" multiple accept="image/*" onchange="previewMultipleImages(this, 'product-images-preview-new')">
                    <div id="product-images-preview-new" class="image-preview mt-3" style="display: none; position: relative;">
                        <button type="button" class="btn btn-sm btn-danger mb-2" onclick="cancelMultipleImages('product_images', 'product-images-preview-new')" title="Remove All Images">
                            <i class="fa fa-times"></i> Cancel All Images
                        </button>
                        <div class="row" id="images-preview-container-new"></div>
                    </div>
                    <small class="form-text text-muted"><i class="fa fa-check-circle text-success"></i> Hold <strong>Ctrl</strong> (or <strong>Cmd</strong> on Mac) to select multiple images, or drag and drop multiple files. You can add unlimited images - no limit! <br><i class="fa fa-arrows-alt text-info"></i> <strong>Tip:</strong> After selecting images, drag the preview images below to reorder them before saving. The order you set here will be saved.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="product_is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="product_is_active">
                            Active
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Existing Products List -->
<div class="card">
    <div class="card-header">
        <h3>Existing Products</h3>
    </div>
    <div class="card-body">
        <div class="alert alert-info mb-3">
            <i class="fa fa-info-circle"></i> <strong>How to Edit:</strong> Click the "Edit All" button on any product row to edit all content, including text fields and images. You can upload new images from your device to replace existing ones.
        </div>
        <div class="alert alert-info mb-3">
            <i class="fa fa-grip-vertical"></i> <strong>Drag & Drop to Reorder:</strong> Click and hold the grip icon (⋮⋮) on the left of any product row, then drag it to your desired position. The order will be saved automatically.
        </div>
        @if($products->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                            <th>Order</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>SKU</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="products-sortable">
                        @foreach($products as $product)
                            <tr data-id="{{ $product->id }}" class="product-row">
                                <td class="drag-handle" style="cursor: move; width: 50px; text-align: center;">
                                    <i class="fa fa-grip-vertical text-muted" style="font-size: 18px;"></i>
                                </td>
                                <td>{{ $product->order }}</td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-width: 80px; max-height: 80px; height: auto; border: 1px solid #ddd; border-radius: 5px; padding: 3px; cursor: pointer;" onclick="showImageModal('{{ $product->image }}', '{{ $product->name }}')">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->sku ?? '-' }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary mb-1" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">
                                        <i class="fa fa-edit"></i> Edit All
                                    </button>
                                    <form method="POST" action="{{ route('products.destroy', $product->id) }}" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product? All images and content will be permanently removed.')">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Product Modal -->
                            <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title"><i class="fa fa-edit"></i> Edit Product - All Fields</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data" onsubmit="return reorderFilesBeforeSubmit(this, 'images')">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                                                <div class="alert alert-info">
                                                    <i class="fa fa-info-circle"></i> <strong>Edit all fields below:</strong> You can modify text content and upload new images from your device. Images will be replaced when you save.
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="product_name{{ $product->id }}" class="form-label"><strong>Product Name (English)</strong> <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="product_name{{ $product->id }}" name="name" value="{{ $product->name }}" required placeholder="e.g., Modern Smart Phone">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="product_name_ar{{ $product->id }}" class="form-label"><strong>Product Name (Arabic)</strong></label>
                                                        <input type="text" class="form-control" id="product_name_ar{{ $product->id }}" name="name_ar" value="{{ $product->name_ar }}" placeholder="e.g., هاتف ذكي عصري" dir="rtl">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="product_description{{ $product->id }}" class="form-label"><strong>Description (English)</strong></label>
                                                        <textarea class="form-control" id="product_description{{ $product->id }}" name="description" rows="4" placeholder="Enter product description">{{ $product->description }}</textarea>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="product_description_ar{{ $product->id }}" class="form-label"><strong>Description (Arabic)</strong></label>
                                                        <textarea class="form-control" id="product_description_ar{{ $product->id }}" name="description_ar" rows="4" placeholder="أدخل وصف المنتج" dir="rtl">{{ $product->description_ar }}</textarea>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="product_sku{{ $product->id }}" class="form-label"><strong>SKU</strong></label>
                                                        <input type="text" class="form-control" id="product_sku{{ $product->id }}" name="sku" value="{{ $product->sku }}" placeholder="e.g., Ch-256xl">
                                                    </div>
                                                            <div class="col-md-6 mb-3">
                                                        <label for="product_category_id{{ $product->id }}" class="form-label"><strong>Category</strong></label>
                                                        <select class="form-control" id="product_category_id{{ $product->id }}" name="category_id">
                                                            <option value="">-- Select Category (Optional) --</option>
                                                            @foreach($categories as $category)
                                                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <small class="form-text text-muted mb-2">Select a category from the dropdown above</small>
                                                        <label for="product_category{{ $product->id }}" class="form-label"><strong>Category (Legacy - Text Field)</strong></label>
                                                        <input type="text" class="form-control" id="product_category{{ $product->id }}" name="category" value="{{ $product->category }}" placeholder="e.g., Electronics, Smart Devices">
                                                        <small class="form-text text-muted">Legacy field. Use the dropdown above for proper category assignment.</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="product_order{{ $product->id }}" class="form-label"><strong>Order</strong></label>
                                                        <input type="number" class="form-control" id="product_order{{ $product->id }}" name="order" value="{{ $product->order }}">
                                                    </div>
                                                    <div class="col-12 mb-4">
                                                        <hr>
                                                        <h6 class="mb-3"><i class="fa fa-image"></i> <strong>Image Management</strong></h6>
                                                        <p class="text-muted">Upload new image from your device to replace existing one. Supported formats: JPG, PNG, GIF, WEBP (Max 10MB)</p>
                                                    </div>
                                                    <div class="col-12 mb-4">
                                                        <label for="product_image{{ $product->id }}" class="form-label"><strong>Product Image</strong></label>
                                                        @if($product->image)
                                                            <div class="mb-3 p-3 bg-light rounded">
                                                                <p class="mb-2 text-primary"><strong><i class="fa fa-image"></i> Current Product Image:</strong></p>
                                                                <div class="current-image-preview text-center">
                                                                    <img src="{{ $product->image }}" alt="Current product" id="current-product-image-{{ $product->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #28a745; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="mb-3 p-3 bg-light rounded text-center">
                                                                <p class="text-muted"><i class="fa fa-image"></i> No product image uploaded yet</p>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-success btn-lg w-100 mb-3" for="product_image{{ $product->id }}" style="cursor: pointer;">
                                                                <i class="fa fa-upload"></i> {{ $product->image ? 'Upload New Product Image from Device' : 'Upload Product Image from Device' }}
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="product_image{{ $product->id }}" name="image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImageWithRequired(this, 'product-preview-{{ $product->id }}', '{{ $product->image ?? '' }}')">
                                                            <div id="product-preview-{{ $product->id }}" class="image-preview mt-3 p-3 bg-light rounded" style="display: none; position: relative;">
                                                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" onclick="cancelImagePreview('product_image{{ $product->id }}', 'product-preview-{{ $product->id }}')" style="z-index: 10;" title="Remove Image">
                                                                    <i class="fa fa-times"></i> Cancel
                                                                </button>
                                                                <p class="text-success mb-2"><strong><i class="fa fa-check-circle"></i> New Product Image Preview:</strong></p>
                                                                <div class="text-center">
                                                                    <img src="" alt="New preview" style="max-width: 100%; max-height: 300px; height: auto; border: 3px solid #28a745; border-radius: 8px; padding: 8px; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                </div>
                                                                <p class="text-success mt-2 text-center"><small><i class="fa fa-info-circle"></i> The current image will be replaced when you save.</small></p>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted d-block mt-2"><i class="fa fa-info-circle"></i> Select an image file from your device. Formats: JPG, PNG, GIF, WEBP - Max size: 10MB</small>
                                                    </div>
                                                    <div class="col-12 mb-4">
                                                        <hr>
                                                        <h6 class="mb-3"><i class="fa fa-file-pdf-o"></i> <strong>PDF Management</strong></h6>
                                                        <label for="product_pdf{{ $product->id }}" class="form-label"><strong>Product PDF</strong> (Optional)</label>
                                                        @if($product->pdf)
                                                            <div class="mb-3 p-3 bg-light rounded">
                                                                <p class="mb-2 text-primary"><strong><i class="fa fa-file-pdf-o"></i> Current PDF:</strong></p>
                                                                <div class="text-center">
                                                                    <a href="{{ $product->pdf }}" target="_blank" class="btn btn-danger">
                                                                        <i class="fa fa-file-pdf-o"></i> View Current PDF
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <div class="mb-3 p-3 bg-light rounded text-center">
                                                                <p class="text-muted"><i class="fa fa-file-pdf-o"></i> No PDF uploaded yet</p>
                                                            </div>
                                                        @endif
                                                        <input type="file" class="form-control" id="product_pdf{{ $product->id }}" name="pdf" accept="application/pdf">
                                                        <small class="form-text text-muted d-block mt-2"><i class="fa fa-info-circle"></i> Upload a PDF file (e.g., manual, brochure) - Max size: 50MB</small>
                                                    </div>
                                                    <div class="col-12 mb-4">
                                                        <label class="form-label"><strong>Additional Product Images</strong> (Optional)</label>
                                                        @php
                                                            $productImages = $product->images()->orderBy('order')->get();
                                                        @endphp
                                                        @if($productImages->count() > 0)
                                                            <div class="mb-3 p-3 bg-light rounded">
                                                                <p class="mb-2 text-primary"><strong><i class="fa fa-images"></i> Current Additional Images:</strong></p>
                                                                <p class="text-muted small mb-3">Drag images to reorder. Click X to delete.</p>
                                                                <div class="product-images-list" id="product-images-list-{{ $product->id }}">
                                                                    @foreach($productImages as $productImage)
                                                                        <div class="product-image-item mb-3 p-2 border rounded" data-image-id="{{ $productImage->id }}" style="cursor: move; position: relative;">
                                                                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 delete-image-btn" data-image-id="{{ $productImage->id }}" title="Delete Image" style="z-index: 10;">
                                                                                <i class="fa fa-times"></i>
                                                                            </button>
                                                                            <img src="{{ $productImage->image }}" alt="Product image" style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">
                                                                            <span class="ms-2">Order: <span class="image-order">{{ $productImage->order }}</span></span>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="alert alert-info mb-3">
                                                            <i class="fa fa-info-circle"></i> <strong>Unlimited Images!</strong> You can add as many images as you want. Select multiple files at once or add in batches.
                                                        </div>
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-info btn-lg w-100 mb-3" for="product_images{{ $product->id }}" style="cursor: pointer;">
                                                                <i class="fa fa-upload"></i> Add More Images (Select Multiple Files)
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="product_images{{ $product->id }}" name="images[]" multiple accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewMultipleImages(this, 'product-images-preview-{{ $product->id }}')">
                                                            <div id="product-images-preview-{{ $product->id }}" class="image-preview mt-3" style="display: none; position: relative;">
                                                                <button type="button" class="btn btn-sm btn-danger mb-2" onclick="cancelMultipleImages('product_images{{ $product->id }}', 'product-images-preview-{{ $product->id }}')" title="Remove All Images">
                                                                    <i class="fa fa-times"></i> Cancel All Images
                                                                </button>
                                                                <div class="row" id="images-preview-container-{{ $product->id }}"></div>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted d-block mt-2"><i class="fa fa-check-circle text-success"></i> <strong>No limit!</strong> Hold <strong>Ctrl</strong> (or <strong>Cmd</strong> on Mac) to select multiple images at once, or drag and drop multiple files. You can add unlimited images. <br><i class="fa fa-arrows-alt text-info"></i> <strong>Tip:</strong> After selecting images, drag the preview images below to reorder them before saving. Formats: JPG, PNG, GIF, WEBP - Max size: 10MB each</small>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <hr>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" id="product_is_active{{ $product->id }}" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} style="transform: scale(1.3);">
                                                            <label class="form-check-label" for="product_is_active{{ $product->id }}">
                                                                <strong>Active Status</strong> - Turn on/off to show/hide this product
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
            <p class="text-muted">No products found. Add your first product above.</p>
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

        const productsTable = document.getElementById('products-sortable');
        if (productsTable) {
            new Sortable(productsTable, {
                handle: '.drag-handle',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.modal, button, form',
                forceFallback: true,
                fallbackClass: 'sortable-fallback',
                onStart: function(evt) {
                    evt.item.style.opacity = '0.8';
                },
                onEnd: function(evt) {
                    evt.item.style.opacity = '';
                    updateProductOrder();
                }
            });
        }
    });

    function updateProductOrder() {
        const rows = document.querySelectorAll('#products-sortable tr');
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

        fetch('{{ route("products.updateOrder") }}', {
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
                console.log('Product order updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating product order:', error);
        });
    }

    // Preview multiple images function with sortable capability
    function previewMultipleImages(input, previewContainerId) {
        try {
            const container = document.getElementById(previewContainerId);
            const containerIdParts = previewContainerId.split('-');
            const lastPart = containerIdParts[containerIdParts.length - 1];
            const rowContainer = document.getElementById('images-preview-container-' + lastPart);
            const inputId = input.id;
            
            if (!container) {
                console.warn('Preview container not found:', previewContainerId);
                return;
            }
            if (!rowContainer) {
                console.error('Row container not found:', 'images-preview-container-' + lastPart);
                return;
            }
            
            rowContainer.innerHTML = '';
            
            if (input.files && input.files.length > 0) {
                container.style.display = 'block';
                
                // Store files in a data attribute for later access
                const filesArray = Array.from(input.files);
                // Always set initial order - even if user doesn't drag to reorder
                input.dataset.filesOrder = JSON.stringify(filesArray.map((_, i) => i));
                
                // Create a wrapper div for sortable
                const sortableWrapper = document.createElement('div');
                sortableWrapper.id = 'sortable-images-' + lastPart;
                sortableWrapper.className = 'sortable-images-preview row';
                sortableWrapper.style.cursor = 'move';
                
                let loadedCount = 0;
                const totalFiles = filesArray.length;
                
                filesArray.forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onerror = function() {
                        console.error('Error reading file:', file.name);
                        loadedCount++;
                        if (loadedCount === totalFiles && rowContainer.querySelector('.sortable-images-preview')) {
                            initializeSortable(input, lastPart);
                        }
                    };
                    reader.onload = function(e) {
                        try {
                            const col = document.createElement('div');
                            col.className = 'col-md-3 mb-3 sortable-image-item';
                            col.dataset.fileIndex = index;
                            col.innerHTML = `
                                <div class="border rounded p-2 text-center position-relative" style="cursor: move;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1" onclick="removeSingleImageFromPreview('${inputId}', ${index}, '${lastPart}')" style="z-index: 10;" title="Remove this image">
                                        <i class="fa fa-times"></i>
                                    </button>
                                    <i class="fa fa-grip-vertical position-absolute top-0 start-0 m-1 text-muted" style="font-size: 18px;"></i>
                                    <img src="${e.target.result}" alt="Preview ${index + 1}" style="max-width: 100%; max-height: 150px; height: auto; border-radius: 4px; margin-top: 20px;">
                                    <p class="small mt-2 mb-0">Image <span class="image-number">${index + 1}</span></p>
                                </div>
                            `;
                            sortableWrapper.appendChild(col);
                            loadedCount++;
                            
                            // Initialize sortable when all images are loaded
                            if (loadedCount === totalFiles) {
                                initializeSortable(input, lastPart);
                            }
                        } catch (err) {
                            console.error('Error creating preview element:', err);
                            loadedCount++;
                            if (loadedCount === totalFiles) {
                                initializeSortable(input, lastPart);
                            }
                        }
                    };
                    reader.readAsDataURL(file);
                });
                
                rowContainer.appendChild(sortableWrapper);
            } else {
                container.style.display = 'none';
                // Clear filesOrder when no files selected
                if (input.dataset.filesOrder) {
                    delete input.dataset.filesOrder;
                }
            }
        } catch (error) {
            console.error('Error in previewMultipleImages:', error);
        }
    }
    
    // Helper function to initialize sortable
    function initializeSortable(input, lastPart) {
        setTimeout(() => {
            try {
                if (typeof Sortable !== 'undefined') {
                    const sortableEl = document.getElementById('sortable-images-' + lastPart);
                    if (sortableEl && !sortableEl.sortableInstance) {
                        sortableEl.sortableInstance = new Sortable(sortableEl, {
                            animation: 150,
                            ghostClass: 'sortable-ghost',
                            chosenClass: 'sortable-chosen',
                            dragClass: 'sortable-drag',
                            handle: '.fa-grip-vertical, .sortable-image-item',
                            onEnd: function(evt) {
                                updateImagesOrder(input, lastPart);
                            }
                        });
                    }
                }
            } catch (error) {
                console.error('Error initializing Sortable:', error);
            }
        }, 100);
    }
    
    // Update the order of images based on drag and drop
    function updateImagesOrder(input, containerPart) {
        const sortableEl = document.getElementById('sortable-images-' + containerPart);
        if (!sortableEl) return;
        
        const items = sortableEl.querySelectorAll('.sortable-image-item');
        const newOrder = [];
        items.forEach((item, newIndex) => {
            const oldIndex = parseInt(item.dataset.fileIndex);
            newOrder.push(oldIndex);
            const numberSpan = item.querySelector('.image-number');
            if (numberSpan) {
                numberSpan.textContent = newIndex + 1;
            }
        });
        
        // Store the new order
        input.dataset.filesOrder = JSON.stringify(newOrder);
    }
    
    // Before form submission, reorder files according to user's drag-and-drop order
    function reorderFilesBeforeSubmit(form, inputName) {
        try {
            const input = form.querySelector(`input[name="${inputName}[]"]`);
            if (!input || !input.files || input.files.length === 0) {
                // No images selected, allow form to submit normally
                return true;
            }
            
            const orderStr = input.dataset.filesOrder;
            if (!orderStr) {
                // No reordering was done, allow form to submit normally
                return true;
            }
            
            const order = JSON.parse(orderStr);
            const filesArray = Array.from(input.files);
            
            // Validate order array
            if (!Array.isArray(order) || order.length !== filesArray.length) {
                console.warn('Order array mismatch, submitting without reordering');
                return true;
            }
            
            // Create a new FileList-like structure with reordered files
            const reorderedFiles = order.map(index => {
                if (index >= 0 && index < filesArray.length) {
                    return filesArray[index];
                }
                return null;
            }).filter(file => file !== null);
            
            // Create a new DataTransfer object to set files
            try {
                const dt = new DataTransfer();
                reorderedFiles.forEach(file => {
                    if (file) {
                        dt.items.add(file);
                    }
                });
                
                // Replace the input's files with reordered files
                if (dt.files && dt.files.length > 0) {
                    input.files = dt.files;
                } else {
                    console.warn('DataTransfer failed, submitting with original order');
                }
            } catch (dtError) {
                console.warn('DataTransfer not supported, submitting with original order:', dtError);
                // Form will submit with files in original order
            }
            
            return true; // Allow form submission
        } catch (error) {
            console.error('Error in reorderFilesBeforeSubmit:', error);
            // Always allow form submission even if reordering fails
            return true;
        }
    }

    // Initialize product images sortable and delete functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Setup sortable for each product's images
        document.querySelectorAll('[id^="product-images-list-"]').forEach(listElement => {
            if (typeof Sortable !== 'undefined') {
                new Sortable(listElement, {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    dragClass: 'sortable-drag',
                    onEnd: function(evt) {
                        updateProductImageOrder(listElement.id);
                    }
                });
            }
        });

        // Delete image buttons
        document.querySelectorAll('.delete-image-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const imageId = this.getAttribute('data-image-id');
                if (confirm('Are you sure you want to delete this image?')) {
                    fetch('{{ route("products.deleteImage", ":id") }}'.replace(':id', imageId), {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.closest('.product-image-item').remove();
                            location.reload(); // Reload to update the view
                        }
                    })
                    .catch(error => {
                        console.error('Error deleting image:', error);
                        alert('Error deleting image. Please try again.');
                    });
                }
            });
        });
    });

    function updateProductImageOrder(listId) {
        const productId = listId.replace('product-images-list-', '');
        const items = document.querySelectorAll('#' + listId + ' .product-image-item');
        const order = [];
        
        items.forEach((item, index) => {
            const imageId = item.getAttribute('data-image-id');
            const orderSpan = item.querySelector('.image-order');
            if (imageId && orderSpan) {
                order.push({
                    id: parseInt(imageId),
                    order: index
                });
                orderSpan.textContent = index;
            }
        });

        fetch('{{ route("products.updateImageOrder") }}', {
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
                console.log('Product image order updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating product image order:', error);
        });
    }
    
    // Preview image and handle required attribute restoration
    function previewImageWithRequired(input, previewId, currentImage = '') {
        // Restore required attribute if it was previously required
        if (input.dataset.wasRequired === 'true') {
            input.setAttribute('required', 'required');
            delete input.dataset.wasRequired;
        }
        
        // Call the original previewImage function
        previewImage(input, previewId, currentImage);
    }
    
    // Cancel/Remove single image preview
    function cancelImagePreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        
        if (input) {
            // Clear the file input
            input.value = '';
            
            // Store if it was required (for main product image)
            if (input.hasAttribute('required')) {
                input.dataset.wasRequired = 'true';
                input.removeAttribute('required');
            }
        }
        
        if (preview) {
            // Hide the preview
            preview.style.display = 'none';
            
            // Clear the preview image
            const img = preview.querySelector('img');
            if (img) {
                img.src = '';
            }
        }
    }
    
    // Cancel/Remove multiple images preview
    function cancelMultipleImages(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const containerIdParts = previewId.split('-');
        const lastPart = containerIdParts[containerIdParts.length - 1];
        const rowContainer = document.getElementById('images-preview-container-' + lastPart);
        
        if (input) {
            // Clear the file input
            input.value = '';
            
            // Clear filesOrder data attribute
            if (input.dataset.filesOrder) {
                delete input.dataset.filesOrder;
            }
            
            // Destroy Sortable instance if it exists
            const sortableEl = document.getElementById('sortable-images-' + lastPart);
            if (sortableEl && sortableEl.sortableInstance) {
                try {
                    sortableEl.sortableInstance.destroy();
                    sortableEl.sortableInstance = null;
                } catch (e) {
                    console.warn('Error destroying Sortable instance:', e);
                }
            }
        }
        
        if (preview) {
            // Hide the preview
            preview.style.display = 'none';
        }
        
        if (rowContainer) {
            // Clear the preview container
            rowContainer.innerHTML = '';
        }
    }
    
    // Remove a single image from multiple images preview
    function removeSingleImageFromPreview(inputId, fileIndex, containerPart) {
        const input = document.getElementById(inputId);
        if (!input || !input.files || input.files.length === 0) return;
        
        const filesArray = Array.from(input.files);
        if (fileIndex < 0 || fileIndex >= filesArray.length) return;
        
        // Get current display order
        const currentOrder = input.dataset.filesOrder ? JSON.parse(input.dataset.filesOrder) : filesArray.map((_, i) => i);
        
        // Find the original file index in the filesArray
        const originalFileIndex = currentOrder[fileIndex];
        
        // Remove the file from the filesArray
        filesArray.splice(originalFileIndex, 1);
        
        // Create a new FileList with remaining files
        const dt = new DataTransfer();
        filesArray.forEach(file => dt.items.add(file));
        input.files = dt.files;
        
        // Reset filesOrder to sequential order (drag order will be lost, but simpler)
        input.dataset.filesOrder = JSON.stringify(filesArray.map((_, i) => i));
        
        // Re-render the preview
        const previewContainerId = 'product-images-preview-' + containerPart;
        previewMultipleImages(input, previewContainerId);
    }
</script>
@endsection
