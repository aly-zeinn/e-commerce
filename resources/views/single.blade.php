
@extends('layout.master')

@section('content')
<style>
/* Dynamic breadcrumb background */
@if($product->image)
.breadcrumb-area {
    background-image: url('{{ $product->image }}');
    background-size: contain;
    background-position: center center;
    background-repeat: no-repeat;
    background-color: #f5f5f5;
}
@else
.breadcrumb-area {
    background-image: url('/assets/images/about/breadcrunb-bg.webp');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
@endif

.breadcrumb-area {
    position: relative;
}

.breadcrumb-area .container {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
}
</style>
<!-- breadcrumb-area start -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <!-- breadcrumb-list start -->
                <ul class="breadcrumb-list">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
                    <li class="breadcrumb-item active">{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}</li>
                </ul>
                <!-- breadcrumb-list end -->
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area end -->
<!-- Product Details Area Start -->
<div class="product-details-area pt-100px pb-100px">
    <div class="container">
        <div class="row flex-lg-row-reverse flex-xl-row-reverse">
            <div class="col-lg-6 col-sm-12 col-xs-12 mb-lm-30px mb-md-30px mb-sm-30px">
                <div class="single-product-sticky mb-30px">
                    <div class="single-product-slider-wrapper d-flex flex-wrap mb-n-30px">
                        @if($product->image)
                            <div class="single-product-slider-item mb-30px" data-aos="fade-up" data-aos-delay="200">
                                <a class="venobox" data-gall="myGallery" href="{{ $product->image }}"><img class="img-responsive" src="{{ $product->image }}" alt="{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}"></a>
                            </div>
                        @endif
                        @foreach($product->images as $productImage)
                            <div class="single-product-slider-item mb-30px" data-aos="fade-up" data-aos-delay="{{ 200 + ($loop->index * 200) }}">
                                <a class="venobox" data-gall="myGallery" href="{{ $productImage->image }}"><img class="img-responsive" src="{{ $productImage->image }}" alt="{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}"></a>
                            </div>
                        @endforeach
                        @if(!$product->image && $product->images->count() == 0)
                            <div class="single-product-slider-item mb-30px" data-aos="fade-up" data-aos-delay="200">
                                <img class="img-responsive" src="/assets/images/product-image/1.webp" alt="{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-12 col-xs-12">
                <div class="product-details-sticky">
                    <div class="product-details-content quickview-content">
                        <h2>{{ app()->getLocale() == 'ar' && $product->name_ar ? $product->name_ar : $product->name }}</h2>
                        <p class="mt-30px">{{ (app()->getLocale() == 'ar' && $product->description_ar) ? $product->description_ar : ($product->description ?? 'Lorem ipsum dolor sit amet, consecte adipisicing elit, sed do eiusmll tempor incididunt ut labore et dolore magna aliqua. Ut enim ad mill veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip exet commodo consequat. Duis aute irure dolor') }}</p>
                        @if($product->sku)
                        <div class="pro-details-categories-info pro-details-same-style d-flex m-0">
                            <span>SKU:</span>
                            <ul class="d-flex">
                                <li>
                                    <a href="#">{{ $product->sku }}</a>
                                </li>
                            </ul>
                        </div>
                        @endif
                        @if($product->category_id)
                        <div class="pro-details-categories-info pro-details-same-style d-flex m-0">
                            <span>Categories: </span>
                            <ul class="d-flex">
                                <li>
                                    <a href="{{ route('shop', ['category' => $product->category_id]) }}">{{ $product->category_name }}</a>
                                </li>
                            </ul>
                        </div>
                        @endif
                        @if($product->pdf)
                        <div class="pro-details-categories-info pro-details-same-style d-flex m-0 mt-3">
                            <span>{{ __('common.pdf_download') }}: </span>
                            <ul class="d-flex">
                                <li>
                                    <a href="{{ $product->pdf }}" target="_blank" class="btn btn-danger btn-sm">
                                        <i class="fa fa-file-pdf-o"></i> {{ __('common.download_pdf') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
