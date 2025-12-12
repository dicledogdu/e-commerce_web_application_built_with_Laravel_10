@extends('front.layouts.app')
@section('content')
    <!-- Hero Carousel Section -->
    <section class="section-1">
        <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <picture>
                        <source media="(max-width: 799px)" srcset="{{asset('front-assets/images/esp-2.jpg')}}" />
                        <source media="(min-width: 800px)" srcset="{{asset('front-assets/images/esp-2.jpg')}}" />
                        <img src="{{asset('front-assets/images/esp-2.jpg')}}" alt="Çocuk Modası" style="width:100%; height:100vh; object-fit:cover;" />
                    </picture>
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-4 text-center">
                            <h1 class="display-3 text-white mb-4 fw-bold animate__animated animate__fadeInUp">Çocuk Modası</h1>
                            <p class="lead mx-md-5 px-5 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Çocuklar için konforlu, renkli ve şık kıyafet seçenekleri.</p>
                            <a class="btn btn-primary btn-lg py-3 px-5 mt-3 animate__animated animate__fadeInUp animate__delay-2s" href="{{ route('account.login') }}">
                                <i class="fas fa-shopping-bag me-2"></i>Alışverişe Başla
                            </a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <picture>
                        <source media="(max-width: 799px)" srcset="{{asset('front-assets/images/esp-1.jpg')}}" />
                        <source media="(min-width: 800px)" srcset="{{asset('front-assets/images/esp-1.jpg')}}" />
                        <img src="{{asset('front-assets/images/esp-1.jpg')}}" alt="Kadın Modası" style="width:100%; height:100vh; object-fit:cover;"/>
                    </picture>
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-4 text-center">
                            <h1 class="display-3 text-white mb-4 fw-bold animate__animated animate__fadeInUp">Kadın Modası</h1>
                            <p class="lead mx-md-5 px-5 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Her tarza uygun zarif ve modern kadın giyim koleksiyonları.</p>
                            <a class="btn btn-primary btn-lg py-3 px-5 mt-3 animate__animated animate__fadeInUp animate__delay-2s" href="{{ route('account.login') }}">
                                <i class="fas fa-shopping-bag me-2"></i>Alışverişe Başla
                            </a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <picture>
                        <source media="(max-width: 799px)" srcset="{{asset('front-assets/images/esp-3.jpg')}}" />
                        <source media="(min-width: 800px)" srcset="{{asset('front-assets/images/esp-3.jpg')}}" />
                        <img src="{{asset('front-assets/images/esp-3.jpg')}}" alt="Markalı Kıyafetlerde İndirim" style="width:100%; height:100vh; object-fit:cover;"/>
                    </picture>
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-4 text-center">
                            <h1 class="display-3 text-white mb-4 fw-bold animate__animated animate__fadeInUp">Markalı Kıyafetlerde %70 İndirim</h1>
                            <p class="lead mx-md-5 px-5 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Sevilen markalarda %70'e varan büyük indirim fırsatları.</p>
                            <a class="btn btn-danger btn-lg py-3 px-5 mt-3 animate__animated animate__fadeInUp animate__delay-2s" href="{{ route('account.login') }}">
                                <i class="fas fa-fire me-2"></i>Fırsatları Kaçırma
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Önceki</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Sonraki</span>
            </button>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section-2 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-award text-primary fa-3x"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Kaliteli Ürün</h3>
                        <p class="text-muted mb-0">En yüksek kalite standartlarında üretilen ürünler</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shipping-fast text-success fa-3x"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Ücretsiz Kargo</h3>
                        <p class="text-muted mb-0">150₺ üzeri alışverişlerde ücretsiz kargo</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-undo text-info fa-3x"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">14 Gün İade</h3>
                        <p class="text-muted mb-0">Memnun kalmazsanız 14 gün içinde iade</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-box text-center p-4 h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-headset text-warning fa-3x"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">7/24 Destek</h3>
                        <p class="text-muted mb-0">Her zaman yanınızda müşteri hizmetleri</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section-3 py-5 bg-light">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Kategoriler</h2>
                <p class="lead text-muted">İhtiyacınız olan her şey kategorilerimizde</p>
            </div>
            <div class="row g-4">
                @if(getCategories()->isNotEmpty())
                    @foreach(getCategories() as $category)
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('front.shop', $category->slug) }}" class="text-decoration-none">
                                <div class="category-card position-relative overflow-hidden rounded-3 shadow-sm">
                                    <div class="category-image">
                                        @if($category->image!="")
                                            <img src="{{asset('uploads/category/'.$category->image)}}" alt="{{$category->name}}" class="img-fluid w-100">
                                        @else
                                            <div class="category-placeholder bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                                <i class="fas fa-image fa-3x text-white-50"></i>
                                            </div>
                                        @endif
                                        <div class="category-overlay d-flex align-items-center justify-content-center">
                                            <div class="text-center text-white">
                                                <h3 class="h4 fw-bold mb-2">{{$category->name}}</h3>
                                                <p class="mb-0">{{ $category->products_count }} Ürün</p>
                                                <span class="btn btn-outline-light btn-sm mt-2">Keşfet</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="section-4 py-5">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Öne Çıkan Ürünler</h2>
                <p class="lead text-muted">En popüler ve trend ürünlerimizi keşfedin</p>
            </div>
            @if($featuredProducts->isNotEmpty())
                <div class="row g-4">
                    @foreach($featuredProducts as $product)
                        <div class="col-lg-3 col-md-6">
                            <div class="product-card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                                <div class="product-image position-relative">
                                    <a href="{{route("front.product",$product->slug)}}" class="product-img d-block">
                                        @if($product->image)
                                            <img class="img-fluid w-100" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->title }}" style="height: 250px; object-fit: cover;">
                                        @else
                                            <img class="img-fluid w-100" src="{{ asset('front-assets/images/product-1.jpg') }}" alt="{{ $product->title }}" style="height: 250px; object-fit: cover;">
                                        @endif
                                    </a>
                                    <div class="product-badge position-absolute top-0 start-0 m-3">
                                        @if($product->is_featured)
                                            <span class="badge bg-danger">Öne Çıkan</span>
                                        @endif
                                    </div>
                                    <div class="product-action position-absolute bottom-0 start-0 end-0 p-3">
                                        @if($product->track_qty=='Yes')
                                            @if($product->qty>0)
                                                <button class="btn btn-primary w-100" onclick="addToCart({{$product->id}});">
                                                    <i class="fas fa-shopping-cart me-2"></i>Sepete Ekle
                                                </button>
                                            @else
                                                <button class="btn btn-secondary w-100" disabled>
                                                    <i class="fas fa-times me-2"></i>Stokta Yok
                                                </button>
                                            @endif
                                        @else
                                            <button class="btn btn-primary w-100" onclick="addToCart({{$product->id}});">
                                                <i class="fas fa-shopping-cart me-2"></i>Sepete Ekle
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="product-body p-4">
                                    <h5 class="product-title mb-2">
                                        <a href="{{route('front.product', $product->slug)}}" class="text-decoration-none text-dark fw-bold">{{$product->title}}</a>
                                    </h5>
                                    <div class="product-price d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="h5 text-primary fw-bold mb-0">{{$product->price}}₺</span>
                                            @if($product->compare_price >0)
                                                <span class="text-muted text-decoration-line-through ms-2">{{$product->compare_price}}₺</span>
                                            @endif
                                        </div>
                                        <div class="product-rating text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Latest Products Section -->
    <section class="section-5 py-5 bg-light">
        <div class="container">
            <div class="section-title text-center mb-5">
                <h2 class="display-5 fw-bold text-dark mb-3">Son Eklenen Ürünler</h2>
                <p class="lead text-muted">En yeni ürünlerimizi ilk siz keşfedin</p>
            </div>
            @if($latestProducts->isNotEmpty())
                <div class="row g-4">
                    @foreach($latestProducts as $product)
                        <div class="col-lg-3 col-md-6">
                            <div class="product-card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                                <div class="product-image position-relative">
                                    <a href="{{route("front.product",$product->slug)}}" class="product-img d-block">
                                        @if($product->image)
                                            <img class="img-fluid w-100" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->title }}" style="height: 250px; object-fit: cover;">
                                        @else
                                            <img class="img-fluid w-100" src="{{ asset('front-assets/images/product-1.jpg') }}" alt="{{ $product->title }}" style="height: 250px; object-fit: cover;">
                                        @endif
                                    </a>
                                    <div class="product-badge position-absolute top-0 start-0 m-3">
                                        <span class="badge bg-success">Yeni</span>
                                    </div>
                                    <div class="product-action position-absolute bottom-0 start-0 end-0 p-3">
                                        @if($product->track_qty=='Yes')
                                            @if($product->qty>0)
                                                <button class="btn btn-primary w-100" onclick="addToCart({{$product->id}});">
                                                    <i class="fas fa-shopping-cart me-2"></i>Sepete Ekle
                                                </button>
                                            @else
                                                <button class="btn btn-secondary w-100" disabled>
                                                    <i class="fas fa-times me-2"></i>Stokta Yok
                                                </button>
                                            @endif
                                        @else
                                            <button class="btn btn-primary w-100" onclick="addToCart({{$product->id}});">
                                                <i class="fas fa-shopping-cart me-2"></i>Sepete Ekle
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div class="product-body p-4">
                                    <h5 class="product-title mb-2">
                                        <a href="{{route('front.product', $product->slug)}}" class="text-decoration-none text-dark fw-bold">{{$product->title}}</a>
                                    </h5>
                                    <div class="product-price d-flex align-items-center justify-content-between">
                                        <div>
                                            <span class="h5 text-primary fw-bold mb-0">{{$product->price}}₺</span>
                                            @if($product->compare_price >0)
                                                <span class="text-muted text-decoration-line-through ms-2">{{$product->compare_price}}₺</span>
                                            @endif
                                        </div>
                                        <div class="product-rating text-warning">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="row">
                    <div class="col-12 text-center">
                        <div class="empty-state p-5">
                            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Henüz yeni eklenen ürün bulunmamaktadır.</h4>
                            <p class="text-muted">Yakında yeni ürünler eklenecek!</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="section-6 py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="h2 fw-bold mb-3">Fırsatları Kaçırma!</h3>
                    <p class="lead mb-0">En yeni ürünler ve özel indirimler için bültenimize abone ol.</p>
                </div>
                <div class="col-lg-6">
                    <div class="newsletter-form">
                        <div class="input-group">
                            <input type="email" class="form-control form-control-lg" placeholder="E-posta adresinizi girin">
                            <button class="btn btn-light btn-lg" type="button">
                                <i class="fas fa-paper-plane me-2"></i>Abone Ol
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('customJs')
<style>
/* Enhanced Home Page Styles */
.carousel-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
}

.carousel-caption {
    z-index: 10;
}

.carousel-caption h1 {
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.carousel-caption p {
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Feature Boxes */
.feature-box {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.feature-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.feature-icon {
    transition: all 0.3s ease;
}

.feature-box:hover .feature-icon {
    transform: scale(1.1);
}

/* Category Cards */
.category-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.category-card:hover {
    transform: translateY(-5px);
}

.category-image {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
}

.category-image img {
    transition: all 0.5s ease;
}

.category-card:hover .category-image img {
    transform: scale(1.1);
}

.category-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.8), rgba(0,0,0,0.6));
    opacity: 0;
    transition: all 0.3s ease;
}

.category-card:hover .category-overlay {
    opacity: 1;
}

/* Product Cards */
.product-card {
    transition: all 0.3s ease;
    background: white;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important;
}

.product-image {
    position: relative;
    overflow: hidden;
}

.product-action {
    transform: translateY(100%);
    transition: all 0.3s ease;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
}

.product-card:hover .product-action {
    transform: translateY(0);
}

.product-title a:hover {
    color: var(--bs-primary) !important;
}

.product-badge {
    z-index: 5;
}

/* Newsletter Section */
.newsletter-form .form-control {
    border: none;
    border-radius: 10px 0 0 10px;
}

.newsletter-form .btn {
    border-radius: 0 10px 10px 0;
    font-weight: 600;
}

/* Responsive Design */
@media (max-width: 768px) {
    .carousel-caption h1 {
        font-size: 2rem;
    }
    
    .carousel-caption p {
        font-size: 1rem;
    }
    
    .feature-box {
        margin-bottom: 1rem;
    }
}

/* Animation Classes */
.animate__animated {
    animation-duration: 1s;
    animation-fill-mode: both;
}

.animate__fadeInUp {
    animation-name: fadeInUp;
}

.animate__delay-1s {
    animation-delay: 0.3s;
}

.animate__delay-2s {
    animation-delay: 0.6s;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translate3d(0, 40px, 0);
    }
    to {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

/* Empty State */
.empty-state {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

/* Section Spacing */
.section-title h2 {
    position: relative;
    padding-bottom: 15px;
}

.section-title h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(90deg, var(--bs-primary), var(--bs-secondary));
    border-radius: 2px;
}
</style>

<script>
// Enhanced carousel functionality
document.addEventListener('DOMContentLoaded', function() {
    // Auto-play carousel
    const carousel = document.getElementById('carouselExampleIndicators');
    if (carousel) {
        const carouselInstance = new bootstrap.Carousel(carousel, {
            interval: 5000,
            wrap: true
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    document.querySelectorAll('.feature-box, .category-card, .product-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
});
</script>
@endsection
