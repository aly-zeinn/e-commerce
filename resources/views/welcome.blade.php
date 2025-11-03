@extends('layout.master')

@section('content')
        <style>
        /* Custom Category Card Styles */
        .category-card-wrapper {
            height: 100%;
        }

        .category-card {
            display: block;
            height: 100%;
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            text-decoration: none;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            text-decoration: none;
        }

        .category-card-image {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
        }

        .category-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .category-card:hover .category-card-image img {
            transform: scale(1.1);
        }

        .category-card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.3) 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .category-card:hover .category-card-overlay {
            opacity: 1;
        }

        .category-card-content {
            padding: 25px 20px;
            background: #fff;
            position: relative;
            z-index: 1;
        }

        .category-card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 0 0 10px 0;
            transition: color 0.3s ease;
        }

        .category-card:hover .category-card-title {
            color: #ff6b6b;
        }

        .category-card-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #666;
            transition: all 0.3s ease;
        }

        .category-card:hover .category-card-btn {
            color: #ff6b6b;
            gap: 12px;
        }

        .category-card-btn i {
            transition: transform 0.3s ease;
        }

        .category-card:hover .category-card-btn i {
            transform: translateX(5px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .category-card-image {
                height: 200px;
            }
            
            .category-card-content {
                padding: 20px 15px;
            }
            
            .category-card-title {
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            .category-card-image {
                height: 180px;
            }
        }
        
        /* Fashion banner - show full image without cropping */
        .fashion-area {
            background-size: contain !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-color: #f5f5f5 !important;
        }
        
        /* Remove spacing from right side of Our Products section */
        .feature-product-area .col-xl-6.col-lg-6:last-child {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        .feature-product-area .feature-right-content {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        .feature-product-area .feature-right-content.mt-30px {
            margin-top: 0 !important;
        }
        
        .feature-product-area .feature-right-content .image-side {
            margin: 0 !important;
            padding: 0 !important;
        }
        </style>
        <!-- Category Area Start -->
        <div class="category-area pt-100px pb-100px">
            <div class="container">
                <!-- Section Title & Tab Start -->
                <div class="row">
                    <div class="col-12">
                        <!-- Section Title Start -->
                        <div class="section-title text-center mb-30px">
                            <h2 class="title">{{ __('common.shop_by_categories') }}</h2>
                            <p>{{ __('common.explore_categories') }}</p>
                        </div>
                        <!-- Section Title End -->
                    </div>
                </div>
                <!-- Section Title & Tab End -->
                <div class="row">
                    <div class="col-12">
                                <div class="row mb-n-30px">
                            @forelse($categories as $category)
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-6 mb-30px">
                                <div class="category-card-wrapper">
                                    <a href="{{ route('shop', ['category' => $category->id]) }}" class="category-card">
                                        <div class="category-card-image">
                                            @if($category->image)
                                                <img src="{{ $category->image }}" alt="{{ $category->name }}" />
                                            @else
                                                <img src="/assets/images/product-image/1.webp" alt="{{ $category->name }}" />
                                            @endif
                                            <div class="category-card-overlay"></div>
                                        </div>
                                        <div class="category-card-content">
                                            <h4 class="category-card-title">{{ app()->getLocale() == 'ar' && $category->name_ar ? $category->name_ar : $category->name }}</h4>
                                            <span class="category-card-btn">{{ __('common.shop_now') }} <i class="fa fa-arrow-right"></i></span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <p>{{ __('common.no_categories') }}</p>
                                </div>
                            </div>
                            @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
        <!-- Category Area End -->
        <!-- Fashion Area Start -->
        @if(isset($banners['fashion']) && $banners['fashion'])
        <div class="fashion-area" data-bg-image="{{ $banners['fashion']->image }}">
            <div class="container h-100">
                <div class="row justify-content-center align-items-center h-100">
                    <div class="col-12 text-center">
                        @if($banners['fashion']->title)
                        <h2 class="title">{!! nl2br(e($banners['fashion']->title)) !!}</h2>
                        @endif
                        @if($banners['fashion']->link)
                                <a href="{{ $banners['fashion']->link }}" class="btn btn-primary text-capitalize m-auto">{{ $banners['fashion']->button_text ?? __('common.shop_now') }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @else
        <!-- Default Fashion Area -->
        <div class="fashion-area" data-bg-image="/assets/images/fashion/fashion-bg.webp">
            <div class="container h-100">
                <div class="row justify-content-center align-items-center h-100">
                    <div class="col-12 text-center">
                        <h2 class="title"> <span>Smart Fashion</span> With Smart Devices </h2>
                        <a href="{{ url('/shop') }}" class="btn btn-primary text-capitalize m-auto">Shop All Devices</a>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <!-- Fashion Area End -->
        <!-- Feature product area start -->
        <div class="feature-product-area pt-100px pb-100px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center">
                            <h2 class="title">{{ __('common.our_products') }}</h2>
                            <p>{{ __('common.lorem_ipsum_products') }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-6 mb-md-35px mb-lm-35px">
                        @if(isset($featuredOffers['featured1']) && $featuredOffers['featured1'])
                        <div class="image-side">
                            <img src="{{ $featuredOffers['featured1']->image }}" alt="{{ $featuredOffers['featured1']->title ?? '' }}">
                        </div>
                        @else
                        <!-- Default Featured 1 -->
                        <div class="image-side">
                            <img src="/assets/images/feature-image/1.webp" alt="">
                        </div>
                        @endif
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        @if(isset($featuredOffers['featured2']) && $featuredOffers['featured2'])
                        <div class="image-side">
                            <img src="{{ $featuredOffers['featured2']->image }}" alt="{{ $featuredOffers['featured2']->title ?? '' }}">
                        </div>
                        @else
                        <!-- Default Featured 2 -->
                        <div class="image-side">
                            <img src="/assets/images/feature-image/2.webp" alt=""> 
                        </div>
                        @endif
                        @if(isset($featuredOffers['featured3']) && $featuredOffers['featured3'])
                        <div class="image-side">
                            <img src="{{ $featuredOffers['featured3']->image }}" alt="{{ $featuredOffers['featured3']->title ?? '' }}">
                        </div>
                        @else
                        <!-- Default Featured 3 -->
                        <div class="image-side">
                            <img src="/assets/images/feature-image/3.webp" alt="">
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- Feature product area End -->
        <!-- Brand area start -->
        <div class="brand-area pt-100px pb-100px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center mb-60px">
                            <h2 class="title">{{ __('common.our_clients') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="brand-slider swiper-container">
                    <div class="swiper-wrapper align-items-center">
                        @forelse($partners as $partner)
                        <div class="swiper-slide brand-slider-item text-center">
                            <a href="{{ $partner->link ?? '#' }}"><img class=" img-fluid" src="{{ $partner->image }}" alt="{{ $partner->name ?? 'Partner' }}" /></a>
                        </div>
                        @empty
                        <!-- Default logos if no partners -->
                        <div class="swiper-slide brand-slider-item text-center">
                            <a href="#"><img class=" img-fluid" src="/assets/images/partner/1.png" alt="" /></a>
                        </div>
                        <div class="swiper-slide brand-slider-item text-center">
                            <a href="#"><img class=" img-fluid" src="/assets/images/partner/2.png" alt="" /></a>
                        </div>
                        <div class="swiper-slide brand-slider-item text-center">
                            <a href="#"><img class=" img-fluid" src="/assets/images/partner/3.png" alt="" /></a>
                        </div>
                        <div class="swiper-slide brand-slider-item text-center">
                            <a href="#"><img class=" img-fluid" src="/assets/images/partner/4.png" alt="" /></a>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <!-- Brand area end -->
@endsection
