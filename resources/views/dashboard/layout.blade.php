<!DOCTYPE html>
<html lang="zxx" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="robots" content="index, follow" />
    <meta name="description" content="Dashboard">
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/logo/logo.png?v={{ time() }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/logo/logo.png?v={{ time() }}" />
    <link rel="shortcut icon" type="image/png" href="/assets/images/logo/logo.png?v={{ time() }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/logo/logo.png?v={{ time() }}" />
    <!-- CSS -->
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
        
        @media (max-width: 768px) {
            .dashboard-sidebar {
                position: relative;
                top: 0;
                margin-bottom: 30px;
            }
        }
        
        /* Product Images Sortable Styles */
        .sortable-images-preview .sortable-image-item {
            transition: all 0.3s ease;
        }
        .sortable-images-preview .sortable-image-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .sortable-images-preview .sortable-image-item .fa-grip-vertical {
            opacity: 0.5;
            transition: opacity 0.3s ease;
        }
        .sortable-images-preview .sortable-image-item:hover .fa-grip-vertical {
            opacity: 1;
            color: #007bff !important;
        }
        .sortable-images-preview .sortable-ghost {
            opacity: 0.4;
            background: #f0f0f0;
        }
        .sortable-images-preview .sortable-chosen {
            cursor: move;
            border: 2px dashed #007bff !important;
        }
        .sortable-images-preview .sortable-drag {
            opacity: 0.8;
        }
        
        /* Product Table Drag and Drop Styles */
        .product-row {
            transition: all 0.3s ease;
        }
        .product-row:hover {
            background-color: #f8f9fa !important;
            transform: translateX(5px);
        }
        .drag-handle {
            transition: all 0.3s ease;
        }
        .drag-handle:hover {
            background-color: #e9ecef;
        }
        .drag-handle:hover .fa-grip-vertical {
            color: #007bff !important;
            transform: scale(1.2);
        }
        #products-sortable .sortable-ghost {
            opacity: 0.4;
            background: #f0f0f0 !important;
            border: 2px dashed #007bff;
        }
        #products-sortable .sortable-chosen {
            cursor: grabbing !important;
            background-color: #e7f3ff !important;
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        #products-sortable .sortable-drag {
            opacity: 0.8;
        }
        #products-sortable .sortable-fallback {
            opacity: 0.8;
        }
        #products-sortable tr.sortable-ghost td {
            border-top: 2px dashed #007bff;
            border-bottom: 2px dashed #007bff;
        }
    </style>
    @yield('styles')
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
                                <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fa fa-home"></i> Overview
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.sliders') ? 'active' : '' }}" href="{{ route('dashboard.sliders') }}">
                                    <i class="fa fa-sliders"></i> Sliders
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.banners') ? 'active' : '' }}" href="{{ route('dashboard.banners') }}">
                                    <i class="fa fa-image"></i> Banners
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.products') ? 'active' : '' }}" href="{{ route('dashboard.products') }}">
                                    <i class="fa fa-shopping-bag"></i> Products
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.categories') ? 'active' : '' }}" href="{{ route('dashboard.categories') }}">
                                    <i class="fa fa-folder"></i> Categories
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.messages') ? 'active' : '' }}" href="{{ route('dashboard.messages') }}">
                                    <i class="fa fa-envelope"></i> Messages
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.partners') ? 'active' : '' }}" href="{{ route('dashboard.partners') }}">
                                    <i class="fa fa-handshake-o"></i> Partners
                                </a>
                                <a class="nav-link {{ Request::routeIs('dashboard.featured-offers') ? 'active' : '' }}" href="{{ route('dashboard.featured-offers') }}">
                                    <i class="fa fa-star"></i> Our Products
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

                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Dashboard Area End -->
    </div>

    <!-- Global Vendor, plugins JS -->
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
            
            const existingModal = document.getElementById('imageModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
            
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
        });
    </script>
    @yield('scripts')
</body>

</html>
