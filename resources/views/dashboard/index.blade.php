@extends('dashboard.layout')

@section('title', 'Dashboard Overview')

@section('content')
<h1 class="mb-4"><i class="fa fa-dashboard"></i> Dashboard Overview</h1>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-primary"><i class="fa fa-sliders"></i></h2>
                <h4>Sliders</h4>
                <p class="text-muted">Manage your homepage sliders</p>
                <a href="{{ route('dashboard.sliders') }}" class="btn btn-primary">Manage Sliders</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-success"><i class="fa fa-image"></i></h2>
                <h4>Banners</h4>
                <p class="text-muted">Manage your banner advertisements</p>
                <a href="{{ route('dashboard.banners') }}" class="btn btn-success">Manage Banners</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-info"><i class="fa fa-shopping-bag"></i></h2>
                <h4>Products</h4>
                <p class="text-muted">Manage your product catalog</p>
                <a href="{{ route('dashboard.products') }}" class="btn btn-info">Manage Products</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-warning"><i class="fa fa-folder"></i></h2>
                <h4>Categories</h4>
                <p class="text-muted">Manage product categories</p>
                <a href="{{ route('dashboard.categories') }}" class="btn btn-warning">Manage Categories</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-danger"><i class="fa fa-handshake-o"></i></h2>
                <h4>Partners</h4>
                <p class="text-muted">Manage client/partner logos</p>
                <a href="{{ route('dashboard.partners') }}" class="btn btn-danger">Manage Partners</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <h2 class="text-purple"><i class="fa fa-star"></i></h2>
                <h4>Our Products</h4>
                <p class="text-muted">Manage featured products section</p>
                <a href="{{ route('dashboard.featured-offers') }}" class="btn btn-warning">Manage Products</a>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h3>Quick Stats</h3>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-2">
                <h3 class="text-primary">{{ \App\Models\Slider::count() }}</h3>
                <p class="text-muted">Total Sliders</p>
            </div>
            <div class="col-md-2">
                <h3 class="text-success">{{ \App\Models\Banner::count() }}</h3>
                <p class="text-muted">Total Banners</p>
            </div>
            <div class="col-md-2">
                <h3 class="text-info">{{ \App\Models\Product::count() }}</h3>
                <p class="text-muted">Total Products</p>
            </div>
            <div class="col-md-2">
                <h3 class="text-warning">{{ \App\Models\Category::count() }}</h3>
                <p class="text-muted">Total Categories</p>
            </div>
            <div class="col-md-2">
                <h3 class="text-danger">{{ \App\Models\Partner::count() }}</h3>
                <p class="text-muted">Total Partners</p>
            </div>
            <div class="col-md-2">
                <h3 class="text-secondary">{{ \App\Models\FeaturedOffer::count() }}</h3>
                <p class="text-muted">Our Products</p>
            </div>
        </div>
    </div>
</div>
@endsection
