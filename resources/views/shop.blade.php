<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce - Product page</title>
    <meta name="robots" content="index, follow" />
    <meta name="description" content="E-Commerce Store for Smart Products">
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/logo/logo.png?v={{ time() }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/logo/logo.png?v={{ time() }}" />
    <link rel="shortcut icon" type="image/png" href="assets/images/logo/logo.png?v={{ time() }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/logo/logo.png?v={{ time() }}" />
    <!-- CSS
    ============================================ -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/font.awesome.css" />
    <link rel="stylesheet" href="assets/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/venobox.css">
    <link rel="stylesheet" href="assets/css/jquery-ui.min.css">
    <!-- Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Minify Version -->
    <!-- <link rel="stylesheet" href="assets/css/plugins.min.css">
    <link rel="stylesheet" href="assets/css/style.min.css"> -->
    <style>
    /* Global image constraint styles */
    img {
        max-width: 100%;
        height: auto;
    }
    
    /* Banner images */
    .single-banner img {
        max-width: 100%;
        height: auto;
        width: 100%;
    }
    
    /* Feature offer images */
    .feature-image img,
    .feature-right-content .image-side img {
        max-width: 100%;
        height: auto;
    }
    
    /* Partner/Client logos */
    .brand-slider-item img {
        max-width: 100%;
        height: auto;
        max-height: 80px;
        object-fit: contain;
    }
    
    /* Product images */
    .single-product-item img {
        max-width: 100%;
        height: auto;
    }
    
    /* Make product text visible */
    .product .content {
        background: #fff !important;
    }
    
    .product .title a,
    .product .category a {
        color: #000 !important;
        font-weight: 600;
    }
    
    .product .title a:hover,
    .product .category a:hover {
        color: #333 !important;
    }
    
    .product .content p {
        color: #666 !important;
    }
    
    /* Make sidebar categories black */
    .sidebar-list a {
        color: #000 !important;
    }
    
    .sidebar-list a:hover {
        color: #333 !important;
    }
    
    .list-group-item a {
        color: #000 !important;
    }
    
    .list-group-item.active a {
        color: #000 !important;
        font-weight: 600;
    }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <header>
            <!-- Header action area start -->
            <div class="header-bottom  d-none d-lg-block">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-lg-3 col">
                            <div class="header-logo">
                                <a href="{{ url('/') }}"><img src="/assets/images/logo/logo.png" alt="Site Logo" /></a>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="search-element">
                                <form action="{{ route('shop') }}" method="GET">
                                    <input type="text" name="search" placeholder="Search" value="{{ request('search') }}" />
                                    <button type="submit"><i class="pe-7s-search"></i></button>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-3 col">
                            <div class="header-actions">
                                <a href="#offcanvas-cart" class="header-action-btn header-action-btn-cart offcanvas-toggle pr-0">
                                    <i class="pe-7s-shopbag"></i>
                                    <span class="header-action-num">0</span>
                                    <!-- <span class="cart-amount">€30.00</span> -->
                                </a>
                                <a href="#offcanvas-mobile-menu" class="header-action-btn header-action-btn-menu offcanvas-toggle d-lg-none">
                                    <i class="pe-7s-menu"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Header action area end -->
            <!-- Header action area start -->
            <div class="header-bottom d-lg-none sticky-nav style-1">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-lg-3 col">
                            <div class="header-logo">
                                <a href="{{ url('/') }}"><img src="/assets/images/logo/logo.png" alt="Site Logo" /></a>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="search-element">
                                <form action="{{ route('shop') }}" method="GET">
                                    <input type="text" name="search" placeholder="Search" value="{{ request('search') }}" />
                                    <button type="submit"><i class="pe-7s-search"></i></button>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-3 col">
                            <div class="header-actions">
                                <a href="#offcanvas-cart" class="header-action-btn header-action-btn-cart offcanvas-toggle pr-0">
                                    <i class="pe-7s-shopbag"></i>
                                    <span class="header-action-num">0</span>
                                    <!-- <span class="cart-amount">€30.00</span> -->
                                </a>
                                <a href="#offcanvas-mobile-menu" class="header-action-btn header-action-btn-menu offcanvas-toggle d-lg-none">
                                    <i class="pe-7s-menu"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Header action area end -->
            <!-- header navigation area start -->
            <div class="header-nav-area d-none d-lg-block sticky-nav">
                <div class="container">
                    <div class="header-nav">
                        <div class="main-menu position-relative">
                            <ul>
                                <li><a href="{{ url('/') }}">{{ __('common.home') }}</a></li>
                                <li><a href="{{ url('/about') }}">{{ __('common.about') }}</a></li>
                                <li><a href="{{ url('/shop') }}">{{ __('common.shop') }}</a></li>
                                <li><a href="{{ url('/contact') }}">{{ __('common.contact') }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header navigation area end -->
            <div class="mobile-search-box d-lg-none">
                <div class="container">
                    <!-- mobile search start -->
                    <div class="search-element max-width-100">
                        <form action="{{ route('shop') }}" method="GET">
                            <input type="text" name="search" placeholder="Search" value="{{ request('search') }}" />
                            <button type="submit"><i class="pe-7s-search"></i></button>
                        </form>
                    </div>
                    <!-- mobile search start -->
                </div>
            </div>
        </header>
        <!-- offcanvas overlay start -->
        <div class="offcanvas-overlay"></div>
        <!-- offcanvas overlay end -->
        <!-- OffCanvas Wishlist Start -->
        <div id="offcanvas-wishlist" class="offcanvas offcanvas-wishlist">
            <div class="inner">
                <div class="head">
                    <span class="title">{{ __('common.wishlist') }}</span>
                    <button class="offcanvas-close">×</button>
                </div>
                <div class="body customScroll">
                    <ul class="minicart-product-list">
                        <li class="empty-cart text-center py-5">
                            <p class="mb-3">{{ __('common.empty_wishlist') }}</p>
                            <a href="{{ route('shop') }}" class="btn btn-dark btn-hover-primary">{{ __('common.continue_shopping') }}</a>
                        </li>
                    </ul>
                </div>
                <div class="foot">
                    <div class="buttons">
                        <a href="wishlist.html" class="btn btn-dark btn-hover-primary mt-30px">{{ __('common.view_wishlist') }}</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- OffCanvas Wishlist End -->
        <!-- OffCanvas Cart Start -->
        <div id="offcanvas-cart" class="offcanvas offcanvas-cart">
            <div class="inner">
                <div class="head">
                    <span class="title">{{ __('common.cart') }}</span>
                    <button class="offcanvas-close">×</button>
                </div>
                <div class="body customScroll">
                    <ul class="minicart-product-list">
                        <li class="empty-cart text-center py-5">
                            <p class="mb-3">{{ __('common.empty_cart') }}</p>
                            <a href="{{ route('shop') }}" class="btn btn-dark btn-hover-primary">{{ __('common.continue_shopping') }}</a>
                        </li>
                    </ul>
                </div>
                <div class="foot">
                    <div class="buttons mt-30px">
                        <a href="cart.html" class="btn btn-dark btn-hover-primary mb-30px">{{ __('common.view_cart') }}</a>
                        <a href="checkout.html" class="btn btn-outline-dark current-btn">{{ __('common.checkout') }}</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- OffCanvas Cart End -->
        <!-- OffCanvas Menu Start -->
        <div id="offcanvas-mobile-menu" class="offcanvas offcanvas-mobile-menu">
            <button class="offcanvas-close"></button>
            <div class="user-panel">
                <ul>
                    <li><a href="tel:0123456789"><i class="fa fa-phone"></i> +012 3456 789</a></li>
                    <li><a href="mailto:demo@example.com"><i class="fa fa-envelope-o"></i> demo@example.com</a></li>
                    <li><a href="my-account.html"><i class="fa fa-user"></i> Account</a></li>
                </ul>
            </div>
            <div class="inner customScroll">
                <div class="offcanvas-menu mb-4">
                    <ul>
                        <li><a href="{{ url('/') }}"><span class="menu-text">{{ __('common.home') }}</span></a></li>
                        <li><a href="{{ url('/about') }}">{{ __('common.about') }}</a></li>
                        <li><a href="{{ url('/shop') }}"><span class="menu-text">{{ __('common.shop') }}</span></a></li>
                        <li><a href="{{ url('/contact') }}">{{ __('common.contact_us') }}</a></li>
                    </ul>
                </div>
                <!-- OffCanvas Menu End -->
                <div class="offcanvas-social mt-auto">
                    <ul>
                        <li>
                            <a href="#"><i class="fa fa-facebook"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-google"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-youtube"></i></a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- OffCanvas Menu End -->
        <style>
        /* Dynamic breadcrumb background for shop page */
        @if($shopBanner && $shopBanner->image)
        .breadcrumb-area {
            background-image: url('{{ $shopBanner->image }}');
            background-size: contain;
            background-position: center center;
            background-repeat: no-repeat;
            background-color: #f5f5f5;
        }
        @else
        .breadcrumb-area {
            background-image: url('assets/images/about/breadcrunb-bg.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        @endif
        </style>
        <!-- breadcrumb-area start -->
        <div class="breadcrumb-area">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-12 text-center">
                        <!-- breadcrumb-list start -->
                        <ul class="breadcrumb-list">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item active">Shop</li>
                        </ul>
                        <!-- breadcrumb-list end -->
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb-area end -->
        <!-- Shop Page Start  -->
        <div class="shop-category-area pt-100px pb-100px">
            <div class="container">
                <div class="row">
                    <!-- Categories Sidebar -->
                    <div class="col-lg-3 col-md-4 mb-4">
                        <div class="sidebar-widget">
                            <h4 class="sidebar-title">{{ __('common.categories') }}</h4>
                            <div class="sidebar-list">
                                <ul class="list-group">
                                    <li class="list-group-item {{ !$selectedCategory ? 'active' : '' }}">
                                        <a href="{{ route('shop') }}" class="text-decoration-none d-flex align-items-center">
                                            <i class="fa fa-th-large me-2"></i>
                                            <span>{{ __('common.all_products') }}</span>
                                            <span class="badge bg-secondary ms-auto">{{ \App\Models\Product::where('is_active', true)->count() }}</span>
                                        </a>
                                    </li>
                                    @forelse($categories as $category)
                                        <li class="list-group-item {{ $selectedCategory == $category->id ? 'active' : '' }}">
                                            <a href="{{ route('shop', ['category' => $category->id]) }}" class="text-decoration-none d-flex align-items-center">
                                                @if($category->image)
                                                    <img src="{{ $category->image }}" alt="{{ $category->name }}" style="width: 24px; height: 24px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                                                @else
                                                    <i class="fa fa-folder me-2"></i>
                                                @endif
                                                <span>{{ app()->getLocale() == 'ar' && $category->name_ar ? $category->name_ar : $category->name }}</span>
                                                <span class="badge bg-secondary ms-auto">{{ $category->products()->where('is_active', true)->count() }}</span>
                                            </a>
                                        </li>
                                    @empty
                                        <li class="list-group-item text-muted">{{ __('common.no_categories') }}</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- Products Area -->
                    <div class="col-lg-9 col-md-8">
                        <!-- Shop Top Area Start -->
                        <div class="shop-top-bar d-flex">
                            <p class="compare-product"> <span>12</span> Product Found of <span>30</span></p>
                            <!-- Left Side End -->
                            <div class="shop-tab nav">
                                <button class="active" data-bs-target="#shop-grid" data-bs-toggle="tab">
                                    <i class="fa fa-th" aria-hidden="true"></i>
                                </button>
                                <button data-bs-target="#shop-list" data-bs-toggle="tab">
                                    <i class="fa fa-list" aria-hidden="true"></i>
                                </button>
                            </div>
                            <!-- Right Side Start -->
                            <div class="select-shoing-wrap d-flex align-items-center">
                                <div class="shot-product">
                                    <p>Sort By:</p>
                                </div>
                                <!-- Single Wedge End -->
                                <div class="header-bottom-set dropdown">
                                    <button class="dropdown-toggle header-action-btn" data-bs-toggle="dropdown">Default <i class="fa fa-angle-down"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li><a class="dropdown-item" href="#">Name, A to Z</a></li>
                                        <li><a class="dropdown-item" href="#">Name, Z to A</a></li>
                                        <li><a class="dropdown-item" href="#">Sort By new</a></li>
                                        <li><a class="dropdown-item" href="#">Sort By old</a></li>
                                    </ul>
                                </div>
                                <!-- Single Wedge Start -->
                            </div>
                            <!-- Right Side End -->
                        </div>
                        <!-- Shop Top Area End -->
                        <!-- Shop Bottom Area Start -->
                        <div class="shop-bottom-area">
                            <!-- Tab Content Area Start -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="shop-grid">
                                            <div class="row mb-n-30px">
                                                @forelse($products as $product)
                                                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-xs-6 mb-30px">
                                                    <!-- Single Prodect -->
                                                    <div class="product">
                                                        <div class="thumb">
                                                            <a href="{{ url('/product-details/' . $product->id) }}" class="image">
                                                                <img src="{{ $product->image ?? 'assets/images/product-image/1.webp' }}" alt="{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}" />
                                                                <img class="hover-image" src="{{ $product->image ?? 'assets/images/product-image/1.webp' }}" alt="{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}" />
                                                            </a>
                                                        </div>
                                                        <div class="content">
                                                            <span class="category"><a href="{{ $product->category_id ? route('shop', ['category' => $product->category_id]) : route('shop') }}">{{ $product->category_name ?? 'Uncategorized' }}</a></span>
                                                            <h5 class="title"><a href="{{ url('/product-details/' . $product->id) }}">{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}</a></h5>
                                                        </div>
                                                    </div>
                                                </div>
                                                @empty
                                                <div class="col-12">
                                                    <div class="alert alert-info text-center py-5">
                                                        <h5>No products available</h5>
                                                        <p class="mb-3">Start adding products from the dashboard.</p>
                                                        <a href="{{ route('dashboard.products') }}" class="btn btn-primary">Go to Dashboard</a>
                                                    </div>
                                                </div>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div class="tab-pane fade mb-n-30px" id="shop-list">
                                            @forelse($products as $product)
                                            <div class="shop-list-wrapper mb-30px">
                                                <div class="row">
                                                    <div class="col-md-5 col-lg-5 col-xl-4 mb-lm-30px">
                                                        <div class="product">
                                                            <div class="thumb">
                                                                <a href="{{ url('/product-details/' . $product->id) }}" class="image">
                                                                    <img src="{{ $product->image ?? 'assets/images/product-image/1.webp' }}" alt="{{ $product->name }}" />
                                                                    <img class="hover-image" src="{{ $product->image ?? 'assets/images/product-image/1.webp' }}" alt="{{ $product->name }}" />
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7 col-lg-7 col-xl-8">
                                                        <div class="content-desc-wrap">
                                                            <div class="content">
                                                                <span class="category"><a href="{{ $product->category_id ? route('shop', ['category' => $product->category_id]) : route('shop') }}">{{ $product->category_name ?? 'Uncategorized' }}</a></span>
                                                                <h5 class="title"><a href="{{ url('/product-details/' . $product->id) }}">{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}</a></h5>
                                                                <p>{{ Str::limit((app()->getLocale() == 'ar' && $product->description_ar) ? $product->description_ar : ($product->description ?? 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmodol tempor incididunt ut labore et dolore magna aliqua.'), 150) }}</p>
                                                            </div>
                                                            <div class="box-inner">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @empty
                                            <div class="alert alert-info text-center py-5">
                                                <h5>No products available</h5>
                                                <p class="mb-3">Start adding products from the dashboard.</p>
                                                <a href="{{ route('dashboard.products') }}" class="btn btn-primary">Go to Dashboard</a>
                                            </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Shop Bottom Area End -->
                    </div>
                    <!-- End Products Area -->
                </div>
            </div>
        </div>
    </div>
    <!-- Global Vendor, plugins JS -->
    <!-- JS Files -->
    <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.11.2.min.js"></script>
    <script src="assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="assets/js/plugins/swiper-bundle.min.js"></script>
    <script src="assets/js/plugins/scrollUp.js"></script>
    <script src="assets/js/plugins/venobox.min.js"></script>
    <script src="assets/js/plugins/jquery-ui.min.js"></script>
    <script src="assets/js/plugins/mailchimp-ajax.js"></script>
    <!--Main JS (Common Activation Codes)-->
    <script src="assets/js/main.js"></script>
    
</body>

</html>
