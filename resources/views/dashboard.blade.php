<!DOCTYPE html>
<html lang="zxx" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <meta name="robots" content="index, follow" />
    <meta name="description" content="Dashboard">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="/assets/images/favicon.ico" />
    <!-- CSS
    ============================================ -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/assets/css/font.awesome.css" />
    <link rel="stylesheet" href="/assets/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="/assets/css/animate.min.css">
    <link rel="stylesheet" href="/assets/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="/assets/css/venobox.css" />
    <link rel="stylesheet" href="/assets/css/jquery-ui.min.css" />
    <!-- Style CSS -->
    <link rel="stylesheet" href="/assets/css/style.css" />
    <style>
        .sortable-ghost {
            opacity: 0.4;
            background: #f0f0f0;
        }
        .sortable-chosen {
            cursor: move;
        }
        .sortable-drag {
            opacity: 0.8;
        }
        [data-id] {
            user-select: none;
        }
        
        /* Sidebar Styles */
        .dashboard-sidebar {
            position: sticky;
            top: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px 0;
            height: fit-content;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
        }
        
        .dashboard-sidebar .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 20px;
        }
        
        .dashboard-sidebar .sidebar-header h3 {
            margin: 0;
            color: #333;
            font-size: 1.5rem;
        }
        
        .dashboard-sidebar .nav-link {
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .dashboard-sidebar .nav-link:hover {
            background-color: #f8f9fa;
            color: #007bff;
            border-left-color: #007bff;
        }
        
        .dashboard-sidebar .nav-link.active {
            background-color: #e7f3ff;
            color: #007bff;
            border-left-color: #007bff;
            font-weight: 600;
        }
        
        .dashboard-sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .dashboard-content {
            scroll-margin-top: 20px;
        }
        
        .section-divider {
            margin: 60px 0;
            border-top: 2px solid #e0e0e0;
        }
        
        @media (max-width: 768px) {
            .dashboard-sidebar {
                position: relative;
                top: 0;
                margin-bottom: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <!-- Dashboard Area Start -->
        <div class="dashboard-area pt-100px pb-100px">
            <div class="container-fluid">
                <div class="row">
                    <!-- Sidebar Navigation -->
                    <div class="col-lg-3 col-md-4 mb-4">
                        <div class="dashboard-sidebar">
                            <div class="sidebar-header">
                                <h3><i class="fa fa-dashboard"></i> Dashboard</h3>
                            </div>
                            <nav class="nav flex-column">
                                <a class="nav-link" href="#sliders-section">
                                    <i class="fa fa-sliders"></i> Sliders
                                </a>
                                <a class="nav-link" href="#banners-section">
                                    <i class="fa fa-image"></i> Banners
                                </a>
                                <a class="nav-link" href="#products-section">
                                    <i class="fa fa-shopping-bag"></i> Products
                                </a>
                                <a class="nav-link" href="{{ url('/') }}" target="_blank">
                                    <i class="fa fa-external-link"></i> View Site
                                </a>
                            </nav>
                        </div>
                    </div>
                    
                    <!-- Main Content Area -->
                    <div class="col-lg-9 col-md-8">
                        <div class="dashboard-wrapper">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <!-- Sliders Section -->
                            <div id="sliders-section" class="dashboard-content">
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
                        </div>

                        <!-- Banners Section -->
                        <div id="banners-section" class="dashboard-content section-divider">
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
                                                <option value="banner1">Banner 1 (Left Side)</option>
                                                <option value="banner2">Banner 2 (Top Right)</option>
                                                <option value="banner3">Banner 3 (Bottom Right)</option>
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
                                                                                    <option value="banner1" {{ $banner->position == 'banner1' ? 'selected' : '' }}>Banner 1 (Left Side)</option>
                                                                                    <option value="banner2" {{ $banner->position == 'banner2' ? 'selected' : '' }}>Banner 2 (Top Right)</option>
                                                                                    <option value="banner3" {{ $banner->position == 'banner3' ? 'selected' : '' }}>Banner 3 (Bottom Right)</option>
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

                        <!-- Products Section -->
                        <div id="products-section" class="dashboard-content section-divider">
                            <h1 class="mb-4"><i class="fa fa-shopping-bag"></i> Product Management</h1>
                        
                        <!-- Add New Product Form -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3>Add New Product</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="product_name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="product_name" name="name" required placeholder="e.g., Modern Smart Phone">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="product_sku" class="form-label">SKU</label>
                                            <input type="text" class="form-control" id="product_sku" name="sku" placeholder="e.g., Ch-256xl">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="product_description" class="form-label">Description</label>
                                            <textarea class="form-control" id="product_description" name="description" rows="4" placeholder="Enter product description"></textarea>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="product_price" class="form-label">Price <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="product_price" name="price" step="0.01" min="0" required placeholder="0.00">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="product_old_price" class="form-label">Old Price (Optional)</label>
                                            <input type="number" class="form-control" id="product_old_price" name="old_price" step="0.01" min="0" placeholder="0.00">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="product_stock" class="form-label">Stock Quantity</label>
                                            <input type="number" class="form-control" id="product_stock" name="stock" min="0" value="0">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="product_category" class="form-label">Category</label>
                                            <input type="text" class="form-control" id="product_category" name="category" placeholder="e.g., Electronics, Smart Devices">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="product_order" class="form-label">Order</label>
                                            <input type="number" class="form-control" id="product_order" name="order" value="0">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="product_image" class="form-label">Product Image <span class="text-danger">*</span></label>
                                            <div class="image-upload-wrapper">
                                                <input type="file" class="form-control" id="product_image" name="image" required accept="image/*" onchange="previewImage(this, 'product-preview-new')">
                                                <div id="product-preview-new" class="image-preview mt-3" style="display: none;">
                                                    <img src="" alt="Preview" style="max-width: 300px; height: auto; border: 2px solid #ddd; border-radius: 5px; padding: 5px;">
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">Upload an image file from your device (JPG, PNG, WEBP, etc.) - Max size: 10MB</small>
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
                                <p class="text-muted mb-3"><i class="fa fa-grip-vertical"></i> Drag and drop rows to reorder products</p>
                                @if($products->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px;"><i class="fa fa-grip-vertical"></i></th>
                                                    <th>Order</th>
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Price</th>
                                                    <th>SKU</th>
                                                    <th>Stock</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="products-sortable">
                                                @foreach($products as $product)
                                                    <tr data-id="{{ $product->id }}" style="cursor: move;">
                                                        <td><i class="fa fa-grip-vertical text-muted"></i></td>
                                                        <td>{{ $product->order }}</td>
                                                        <td>
                                                            @if($product->image)
                                                                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-width: 80px; max-height: 80px; height: auto; border: 1px solid #ddd; border-radius: 5px; padding: 3px; cursor: pointer;" onclick="showImageModal('{{ $product->image }}', '{{ $product->name }}')">
                                                            @else
                                                                <span class="text-muted">No image</span>
                                                            @endif
                                                        </td>
                                                        <td><strong>{{ $product->name }}</strong></td>
                                                        <td>
                                                            <strong>${{ number_format($product->price, 2) }}</strong>
                                                            @if($product->old_price)
                                                                <br><small class="text-muted"><strike>${{ number_format($product->old_price, 2) }}</strike></small>
                                                            @endif
                                                        </td>
                                                        <td>{{ $product->sku ?? '-' }}</td>
                                                        <td>{{ $product->stock ?? 0 }}</td>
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
                                                                <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                                                                        <div class="alert alert-info">
                                                                            <i class="fa fa-info-circle"></i> <strong>Edit all fields below:</strong> You can modify text content and upload new images from your device. Images will be replaced when you save.
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-6 mb-3">
                                                                                <label for="product_name{{ $product->id }}" class="form-label"><strong>Product Name</strong> <span class="text-danger">*</span></label>
                                                                                <input type="text" class="form-control" id="product_name{{ $product->id }}" name="name" value="{{ $product->name }}" required placeholder="e.g., Modern Smart Phone">
                                                                            </div>
                                                                            <div class="col-md-6 mb-3">
                                                                                <label for="product_sku{{ $product->id }}" class="form-label"><strong>SKU</strong></label>
                                                                                <input type="text" class="form-control" id="product_sku{{ $product->id }}" name="sku" value="{{ $product->sku }}" placeholder="e.g., Ch-256xl">
                                                                            </div>
                                                                            <div class="col-12 mb-3">
                                                                                <label for="product_description{{ $product->id }}" class="form-label"><strong>Description</strong></label>
                                                                                <textarea class="form-control" id="product_description{{ $product->id }}" name="description" rows="4" placeholder="Enter product description">{{ $product->description }}</textarea>
                                                                            </div>
                                                                            <div class="col-md-4 mb-3">
                                                                                <label for="product_price{{ $product->id }}" class="form-label"><strong>Price</strong> <span class="text-danger">*</span></label>
                                                                                <input type="number" class="form-control" id="product_price{{ $product->id }}" name="price" step="0.01" min="0" value="{{ $product->price }}" required placeholder="0.00">
                                                                            </div>
                                                                            <div class="col-md-4 mb-3">
                                                                                <label for="product_old_price{{ $product->id }}" class="form-label"><strong>Old Price (Optional)</strong></label>
                                                                                <input type="number" class="form-control" id="product_old_price{{ $product->id }}" name="old_price" step="0.01" min="0" value="{{ $product->old_price }}" placeholder="0.00">
                                                                            </div>
                                                                            <div class="col-md-4 mb-3">
                                                                                <label for="product_stock{{ $product->id }}" class="form-label"><strong>Stock Quantity</strong></label>
                                                                                <input type="number" class="form-control" id="product_stock{{ $product->id }}" name="stock" min="0" value="{{ $product->stock ?? 0 }}">
                                                                            </div>
                                                                            <div class="col-md-6 mb-3">
                                                                                <label for="product_category{{ $product->id }}" class="form-label"><strong>Category</strong></label>
                                                                                <input type="text" class="form-control" id="product_category{{ $product->id }}" name="category" value="{{ $product->category }}" placeholder="e.g., Electronics, Smart Devices">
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
                                                                                    <input type="file" class="form-control d-none" id="product_image{{ $product->id }}" name="image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(this, 'product-preview-{{ $product->id }}', '{{ $product->image ?? '' }}')">
                                                                                    <div id="product-preview-{{ $product->id }}" class="image-preview mt-3 p-3 bg-light rounded" style="display: none;">
                                                                                        <p class="text-success mb-2"><strong><i class="fa fa-check-circle"></i> New Product Image Preview:</strong></p>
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
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Dashboard Area End -->
    </div>

    <!-- Global Vendor, plugins JS -->
    <!-- JS Files
    ============================================ -->
    <script src="/assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <script src="/assets/js/vendor/modernizr-3.11.2.min.js"></script>
    <script src="/assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="/assets/js/plugins/swiper-bundle.min.js"></script>
    <script src="/assets/js/plugins/scrollUp.js"></script>
    <script src="/assets/js/plugins/venobox.min.js"></script>
    <script src="/assets/js/plugins/jquery-ui.min.js"></script>
    <script src="/assets/js/plugins/mailchimp-ajax.js"></script>

    <!-- SortableJS for Drag and Drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <!--Main JS (Common Activation Codes)-->
    <script src="/assets/js/main.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if Sortable is available
            if (typeof Sortable === 'undefined') {
                console.error('SortableJS library is not loaded');
                return;
            }

            // Initialize drag and drop for sliders
            const slidersTable = document.getElementById('sliders-sortable');
            if (slidersTable) {
                console.log('Initializing sliders sortable');
                try {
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
                    console.log('Sliders sortable initialized successfully');
                } catch (error) {
                    console.error('Error initializing sliders sortable:', error);
                }
            } else {
                console.log('Sliders table not found');
            }

            // Initialize drag and drop for banners
            const bannersTable = document.getElementById('banners-sortable');
            if (bannersTable) {
                console.log('Initializing banners sortable');
                try {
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
                    console.log('Banners sortable initialized successfully');
                } catch (error) {
                    console.error('Error initializing banners sortable:', error);
                }
            } else {
                console.log('Banners table not found');
            }

            // Initialize drag and drop for products
            const productsTable = document.getElementById('products-sortable');
            if (productsTable) {
                console.log('Initializing products sortable');
                try {
                    new Sortable(productsTable, {
                        handle: 'td:first-child, .fa-grip-vertical',
                        animation: 150,
                        ghostClass: 'sortable-ghost',
                        chosenClass: 'sortable-chosen',
                        dragClass: 'sortable-drag',
                        filter: '.modal',
                        onEnd: function(evt) {
                            updateProductOrder();
                        }
                    });
                    console.log('Products sortable initialized successfully');
                } catch (error) {
                    console.error('Error initializing products sortable:', error);
                }
            } else {
                console.log('Products table not found');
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
                    // Update the order number in the table
                    const orderCell = row.querySelector('td:nth-child(2)');
                    if (orderCell) {
                        orderCell.textContent = index + 1;
                    }
                }
            });

            // Send update to server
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

            // Send update to server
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
                    // Update the order number in the table
                    const orderCell = row.querySelector('td:nth-child(2)');
                    if (orderCell) {
                        orderCell.textContent = index + 1;
                    }
                }
            });

            // Send update to server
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

        // Image preview function
        function previewImage(input, previewId, currentImage = '') {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                const previewDiv = document.getElementById(previewId);
                
                reader.onload = function(e) {
                    const previewImg = previewDiv.querySelector('img');
                    if (previewImg) {
                        previewImg.src = e.target.result;
                        previewDiv.style.display = 'block';
                    }
                }
                
                reader.readAsDataURL(input.files[0]);
            } else if (currentImage && previewId.includes('banner-preview-')) {
                // If file input is cleared, hide preview but show current image
                const previewDiv = document.getElementById(previewId);
                if (previewDiv) {
                    previewDiv.style.display = 'none';
                }
            }
        }

        // Show full image modal
        function showImageModal(imageSrc, imageTitle) {
            const modalHtml = `
                <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">${imageTitle}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="${imageSrc}" alt="${imageTitle}" style="max-width: 100%; height: auto;">
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('imageModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Add new modal
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
            
            // Clean up when modal is hidden
            document.getElementById('imageModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        }

        // Clear preview when form is reset
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('reset', function() {
                    const previews = this.querySelectorAll('.image-preview');
                    previews.forEach(preview => {
                        preview.style.display = 'none';
                        const img = preview.querySelector('img');
                        if (img) img.src = '';
                    });
                });
            });

            // Sidebar navigation smooth scroll and active state
            const sidebarLinks = document.querySelectorAll('.dashboard-sidebar .nav-link');
            const sections = document.querySelectorAll('.dashboard-content');

            // Smooth scroll for sidebar links
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href && href.startsWith('#')) {
                        e.preventDefault();
                        const targetId = href.substring(1);
                        const targetSection = document.getElementById(targetId);
                        if (targetSection) {
                            const offsetTop = targetSection.offsetTop - 80;
                            window.scrollTo({
                                top: offsetTop,
                                behavior: 'smooth'
                            });
                            
                            // Update active state
                            sidebarLinks.forEach(l => l.classList.remove('active'));
                            this.classList.add('active');
                        }
                    }
                });
            });

            // Update active state on scroll
            function updateActiveNav() {
                let currentSection = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 100;
                    if (window.scrollY >= sectionTop) {
                        currentSection = section.getAttribute('id');
                    }
                });

                sidebarLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + currentSection) {
                        link.classList.add('active');
                    }
                });
            }

            window.addEventListener('scroll', updateActiveNav);
            
            // Set initial active state
            updateActiveNav();
        });
    </script>
    <style>
        .image-upload-wrapper {
            position: relative;
        }
        .image-preview {
            transition: all 0.3s ease;
        }
        .image-preview img {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .current-image-preview {
            position: relative;
        }
        .banner-image-preview img:hover {
            transform: scale(1.05);
            transition: transform 0.2s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .btn-outline-primary:hover {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
        }
        .slider-images-preview img:hover {
            transform: scale(1.1);
            transition: transform 0.2s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            z-index: 10;
            position: relative;
        }
        .slider-images-preview {
            flex-wrap: wrap;
        }
    </style>
</body>

</html>
