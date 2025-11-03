@extends('layout.master')

@section('content')
<style>
    .breadcrumb-area {
        background-image: url('{{ $aboutBanner && $aboutBanner->image ? $aboutBanner->image : "assets/images/about/breadcrunb-bg.webp" }}');
    }
</style>
<!-- breadcrumb-area start -->
<div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 text-center">
                <h2 class="breadcrumb-title">{{ __('common.about_us') }}</h2>
                <!-- breadcrumb-list start -->
                <ul class="breadcrumb-list">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('common.breadcrumb_home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('common.about_us') }}</li>
                </ul>
                <!-- breadcrumb-list end -->
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area end -->
<!-- About Monetics Start -->
<div class="about-area pt-100px pb-100px">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="about-wrapper">
                    <div class="about-content">
                        <h2 class="mb-30px">About Monetics</h2>
                        <p class="mb-30px">Monetics provides end-to-end office automation solutions, by supplying reliable, cost-effective office management solutions that support your business needs, enhanced by the highest quality after-sales service.</p>
                        
                        <p class="mb-30px">Monetics supplies and supports a range of office Automation machines including Safes, Printers, Faxes, Copy machines, ID Card printers, Time attendance machines, Que Systems, Exchange Rate Boards, Security Cameras along our money counting machines & fake money detectors.</p>
                        
                        <p>Monetics delivers solutions that help companies save money and enhance productivity through its national presence, product portfolio comprising solutions from world-leading vendors, and the best set of skills in its chosen markets.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About Monetics End -->
@endsection
