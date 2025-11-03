@extends('dashboard.layout')

@section('title', 'Our Products Management - Dashboard')

@section('content')
<h1 class="mb-4"><i class="fa fa-star"></i> Our Products Management</h1>

<!-- Add New Featured Offer Form -->
<div class="card mb-4">
    <div class="card-header">
        <h3>Add New Product</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('featured-offers.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="offer_position" class="form-label">Position <span class="text-danger">*</span></label>
                    <select class="form-control" id="offer_position" name="position" required>
                        <option value="">Select Position</option>
                        <option value="featured1">Featured 1 (Large Left)</option>
                        <option value="featured2">Featured 2 (Small Top Right)</option>
                        <option value="featured3">Featured 3 (Small Bottom Right)</option>
                    </select>
                    <small class="form-text text-muted">Each position can only have one offer</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="offer_order" class="form-label">Order</label>
                    <input type="number" class="form-control" id="offer_order" name="order" value="0">
                </div>
                <div class="col-12 mb-3">
                    <label for="offer_image" class="form-label">Image <span class="text-danger">*</span></label>
                    <div class="image-upload-wrapper">
                        <input type="file" class="form-control" id="offer_image" name="image" required accept="image/*" onchange="previewImage(this, 'offer-preview-new')">
                        <div id="offer-preview-new" class="image-preview mt-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                        </div>
                    </div>
                    <small class="form-text text-muted">Upload an image file (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="offer_title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="offer_title" name="title" placeholder="e.g., Bluetooth Headphone">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="offer_link" class="form-label">Link</label>
                    <input type="text" class="form-control" id="offer_link" name="link" placeholder="e.g., /product-details/1">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="offer_old_price" class="form-label">Old Price</label>
                    <input type="text" class="form-control" id="offer_old_price" name="old_price" placeholder="e.g., $48.50">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="offer_new_price" class="form-label">New Price</label>
                    <input type="text" class="form-control" id="offer_new_price" name="new_price" placeholder="e.g., $38.50">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="offer_countdown_date" class="form-label">Countdown Date</label>
                    <input type="text" class="form-control" id="offer_countdown_date" name="countdown_date" placeholder="e.g., 2024/12/31">
                    <small class="form-text text-muted">Format: YYYY/MM/DD</small>
                </div>
                <div class="col-12 mb-3">
                    <label for="offer_features" class="form-label">Features</label>
                    <textarea class="form-control" id="offer_features" name="features" rows="4" placeholder="Enter one feature per line, e.g.&#10;Predecessor : None.&#10;Support Type : Neutral.&#10;Cushioning : High Energizing.&#10;Total Weight : 300gm"></textarea>
                    <small class="form-text text-muted">Enter one feature per line</small>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="offer_is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="offer_is_active">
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

<!-- Existing Featured Offers List -->
<div class="card">
    <div class="card-header">
        <h3>Existing Products</h3>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3"><i class="fa fa-info-circle"></i> Drag and drop rows to reorder products</p>
        @if($offers->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                            <th>Position</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="offers-sortable">
                        @foreach($offers as $offer)
                            <tr data-id="{{ $offer->id }}" style="cursor: move;">
                                <td><i class="fa fa-grip-vertical text-muted"></i></td>
                                <td><strong>{{ ucfirst($offer->position) }}</strong></td>
                                <td>
                                    <img src="{{ $offer->image }}" alt="{{ $offer->title ?? 'Featured Offer' }}" style="max-width: 150px; max-height: 100px; height: auto; border: 1px solid #ddd; border-radius: 3px; padding: 3px; cursor: pointer;" onclick="showImageModal('{{ $offer->image }}', '{{ $offer->title ?? 'Featured Offer' }}')">
                                </td>
                                <td>{{ $offer->title ?? '-' }}</td>
                                <td>
                                    @if($offer->old_price && $offer->new_price)
                                        <span class="text-decoration-line-through">{{ $offer->old_price }}</span><br>
                                        <strong class="text-danger">{{ $offer->new_price }}</strong>
                                    @elseif($offer->new_price)
                                        <strong>{{ $offer->new_price }}</strong>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($offer->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editOfferModal{{ $offer->id }}">Edit</button>
                                    <form method="POST" action="{{ route('featured-offers.destroy', $offer->id) }}" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Featured Offer Modal -->
                            <div class="modal fade" id="editOfferModal{{ $offer->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Product</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('featured-offers.update', $offer->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_position{{ $offer->id }}" class="form-label">Position <span class="text-danger">*</span></label>
                                                        <select class="form-control" id="offer_position{{ $offer->id }}" name="position" required>
                                                            <option value="featured1" {{ $offer->position == 'featured1' ? 'selected' : '' }}>Featured 1 (Large Left)</option>
                                                            <option value="featured2" {{ $offer->position == 'featured2' ? 'selected' : '' }}>Featured 2 (Small Top Right)</option>
                                                            <option value="featured3" {{ $offer->position == 'featured3' ? 'selected' : '' }}>Featured 3 (Small Bottom Right)</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_order{{ $offer->id }}" class="form-label">Order</label>
                                                        <input type="number" class="form-control" id="offer_order{{ $offer->id }}" name="order" value="{{ $offer->order }}">
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="offer_image{{ $offer->id }}" class="form-label">Image</label>
                                                        @if($offer->image)
                                                            <div class="mb-3">
                                                                <p class="text-muted mb-2"><strong>Current Image:</strong></p>
                                                                <div class="current-image-preview">
                                                                    <img src="{{ $offer->image }}" alt="Current offer" id="current-image-{{ $offer->id }}" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px; background: #f8f9fa;">
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="image-upload-wrapper">
                                                            <label class="btn btn-outline-primary btn-sm mb-2" for="offer_image{{ $offer->id }}">
                                                                <i class="fa fa-upload"></i> Replace Image
                                                            </label>
                                                            <input type="file" class="form-control d-none" id="offer_image{{ $offer->id }}" name="image" accept="image/*" onchange="previewImage(this, 'offer-preview-{{ $offer->id }}', '{{ $offer->image ?? '' }}')">
                                                            <div id="offer-preview-{{ $offer->id }}" class="image-preview mt-3" style="display: none;">
                                                                <p class="text-success mb-2"><strong>New Image Preview:</strong></p>
                                                                <img src="" alt="New preview" style="max-width: 100%; max-height: 300px; height: auto; border: 2px solid #28a745; border-radius: 5px; padding: 5px; background: #f8f9fa;">
                                                                <p class="text-muted mt-2"><small>The current image will be replaced when you save.</small></p>
                                                            </div>
                                                        </div>
                                                        <small class="form-text text-muted">Click "Replace Image" to upload a new image. Max size: 10MB</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_title{{ $offer->id }}" class="form-label">Title</label>
                                                        <input type="text" class="form-control" id="offer_title{{ $offer->id }}" name="title" value="{{ $offer->title }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_link{{ $offer->id }}" class="form-label">Link</label>
                                                        <input type="text" class="form-control" id="offer_link{{ $offer->id }}" name="link" value="{{ $offer->link }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_old_price{{ $offer->id }}" class="form-label">Old Price</label>
                                                        <input type="text" class="form-control" id="offer_old_price{{ $offer->id }}" name="old_price" value="{{ $offer->old_price }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_new_price{{ $offer->id }}" class="form-label">New Price</label>
                                                        <input type="text" class="form-control" id="offer_new_price{{ $offer->id }}" name="new_price" value="{{ $offer->new_price }}">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="offer_countdown_date{{ $offer->id }}" class="form-label">Countdown Date</label>
                                                        <input type="text" class="form-control" id="offer_countdown_date{{ $offer->id }}" name="countdown_date" value="{{ $offer->countdown_date }}">
                                                        <small class="form-text text-muted">Format: YYYY/MM/DD</small>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label for="offer_features{{ $offer->id }}" class="form-label">Features</label>
                                                        <textarea class="form-control" id="offer_features{{ $offer->id }}" name="features" rows="4">{{ is_array($offer->features) ? implode("\n", $offer->features) : '' }}</textarea>
                                                        <small class="form-text text-muted">Enter one feature per line</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="form-check mt-4">
                                                            <input class="form-check-input" type="checkbox" id="offer_is_active{{ $offer->id }}" name="is_active" value="1" {{ $offer->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="offer_is_active{{ $offer->id }}">
                                                                Active
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Update Product</button>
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

        const offersTable = document.getElementById('offers-sortable');
        if (offersTable) {
            new Sortable(offersTable, {
                handle: 'td:first-child, .fa-grip-vertical',
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                filter: '.modal',
                onEnd: function(evt) {
                    updateOfferOrder();
                }
            });
        }
    });

    function updateOfferOrder() {
        const rows = document.querySelectorAll('#offers-sortable tr');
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

        fetch('{{ route("featured-offers.updateOrder") }}', {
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
</script>
@endsection

