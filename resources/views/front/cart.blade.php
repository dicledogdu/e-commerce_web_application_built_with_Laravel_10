@extends('front.layouts.app')

@section('content')
    <!-- Breadcrumb Section -->
    <section class="breadcrumb-section py-4 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{route('front.home')}}" class="text-decoration-none">
                            <i class="fas fa-home me-1"></i>Anasayfa
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{route('front.shop')}}" class="text-decoration-none">Mağaza</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-shopping-cart me-1"></i>Sepet
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="cart-section py-5">
        <div class="container">
            <!-- Alert Messages -->
            @if(Session::has('success'))
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle me-2 fa-lg"></i>
                                <span class="fw-semibold">{{Session::get('success')}}</span>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                        </div>
                    </div>
                </div>
            @endif

            @if(Session::has('error'))
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2 fa-lg"></i>
                                <span class="fw-semibold">{{Session::get('error')}}</span>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                        </div>
                    </div>
                </div>
            @endif

            @if(!empty(Cart::count()>0))
                <div class="row g-4">
                    <!-- Cart Items -->
                    <div class="col-lg-8">
                        <div class="cart-items">
                            <div class="cart-header mb-4">
                                <h2 class="h3 fw-bold text-dark mb-2">
                                    <i class="fas fa-shopping-cart me-2 text-primary"></i>Sepetiniz
                                </h2>
                                <p class="text-muted mb-0">{{Cart::count()}} ürün bulunuyor</p>
                            </div>

                            <div class="cart-items-container">
                                @foreach($cartContent as $item)
                                    @php
                                        $product = App\Models\Product::find($item->id);
                                        $stockAvailable = $product && $product->track_qty == 'Yes' ? $product->qty : 999;
                                        $isOutOfStock = $product && $product->track_qty == 'Yes' && $product->qty <= 0;
                                        $insufficientStock = $product && $product->track_qty == 'Yes' && $item->qty > $product->qty;
                                    @endphp
                                    
                                    <div class="cart-item-card mb-3">
                                        <div class="row g-3 align-items-center">
                                            <!-- Product Details -->
                                            <div class="col-md-6 col-8">
                                                <div class="product-details">
                                                    <h5 class="product-title mb-2">
                                                        <a href="{{route('front.product', $product->slug ?? '#')}}" class="text-decoration-none text-dark fw-bold">
                                                            {{$item->name}}
                                                        </a>
                                                    </h5>
                                                    <div class="product-meta">
                                                        @if($product && $product->track_qty == 'Yes')
                                                            <span class="stock-info">
                                                                <i class="fas fa-box me-1"></i>
                                                                Stok: {{$product->qty}}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class="col-md-2 col-6">
                                                <div class="price-info text-center">
                                                    <span class="price-amount fw-bold text-primary">{{$item->price}}₺</span>
                                                </div>
                                            </div>

                                            <!-- Quantity -->
                                            <div class="col-md-2 col-6">
                                                <div class="quantity-controls">
                                                    @if($isOutOfStock)
                                                        <div class="out-of-stock-badge">
                                                            <span class="badge bg-danger rounded-pill">
                                                                <i class="fas fa-times me-1"></i>Stokta Yok
                                                            </span>
                                                        </div>
                                                    @elseif($insufficientStock)
                                                        <div class="insufficient-stock-badge">
                                                            <span class="badge bg-warning rounded-pill">
                                                                <i class="fas fa-exclamation-triangle me-1"></i>Yetersiz Stok
                                                            </span>
                                                            <small class="d-block text-muted mt-1">Mevcut: {{$product->qty}}</small>
                                                        </div>
                                                    @else
                                                        <div class="quantity-input-group">
                                                            <button class="btn btn-outline-secondary btn-sm quantity-btn minus-btn" 
                                                                    data-id="{{$item->rowId}}" 
                                                                    {{$insufficientStock ? 'disabled' : ''}}>
                                                                <i class="fas fa-minus"></i>
                                                            </button>
                                                            <input type="text" 
                                                                   class="form-control quantity-input text-center" 
                                                                   value="{{$item->qty}}" 
                                                                   {{$insufficientStock ? 'readonly' : ''}}
                                                                   data-row-id="{{$item->rowId}}">
                                                            <button class="btn btn-outline-secondary btn-sm quantity-btn plus-btn" 
                                                                    data-id="{{$item->rowId}}" 
                                                                    {{$insufficientStock || $item->qty >= $stockAvailable ? 'disabled' : ''}}>
                                                                <i class="fas fa-plus"></i>
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Total -->
                                            <div class="col-md-1 col-6">
                                                <div class="total-price text-center">
                                                    <span class="fw-bold text-success">{{number_format($item->price * $item->qty, 2)}}₺</span>
                                                </div>
                                            </div>

                                            <!-- Remove Button -->
                                            <div class="col-md-1 col-6">
                                                <div class="remove-button text-center">
                                                    <button class="btn btn-outline-danger btn-sm rounded-circle" 
                                                            onclick="deleteItem('{{ $item->rowId }}')"
                                                            title="Ürünü Kaldır">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="col-lg-4">
                        <div class="cart-summary-card sticky-top" style="top: 100px;">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-primary text-white py-3">
                                    <h3 class="h5 mb-0 fw-bold">
                                        <i class="fas fa-calculator me-2"></i>Sepet Özeti
                                    </h3>
                                </div>
                                <div class="card-body p-4">
                                    <!-- Summary Items -->
                                    <div class="summary-items mb-4">
                                        <div class="summary-item d-flex justify-content-between align-items-center py-2">
                                            <span class="text-muted">Ara Toplam</span>
                                            <span class="fw-semibold">{{Cart::subtotal()}}</span>
                                        </div>
                                        <div class="summary-item d-flex justify-content-between align-items-center py-2">
                                            <span class="text-muted">
                                                <i class="fas fa-shipping-fast me-1"></i>Kargo
                                            </span>
                                            <span class="fw-semibold text-success">₺0</span>
                                        </div>
                                        <hr class="my-3">
                                        <div class="summary-item d-flex justify-content-between align-items-center py-2">
                                            <span class="h6 fw-bold text-dark">Toplam</span>
                                            <span class="h5 fw-bold text-primary">{{Cart::subtotal()}}</span>
                                        </div>
                                    </div>

                                    <!-- Checkout Button -->
                                    <div class="checkout-section">
                                        <a href="{{route('front.checkout')}}" class="btn btn-primary btn-lg w-100 py-3 fw-bold">
                                            <i class="fas fa-credit-card me-2"></i>Ödeme Yap
                                        </a>
                                    </div>

                                    <!-- Continue Shopping -->
                                    <div class="continue-shopping text-center mt-3">
                                        <a href="{{route('front.shop')}}" class="text-decoration-none text-muted">
                                            <i class="fas fa-arrow-left me-1"></i>Alışverişe Devam Et
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="empty-cart-container text-center py-5">
                    <div class="empty-cart-card">
                        <div class="empty-cart-icon mb-4">
                            <i class="fas fa-shopping-cart fa-5x text-muted"></i>
                        </div>
                        <h2 class="h3 fw-bold text-dark mb-3">Sepetiniz Boş</h2>
                        <p class="text-muted mb-4">Henüz sepetinize ürün eklemediniz. Hemen alışverişe başlayın!</p>
                        <div class="empty-cart-actions">
                            <a href="{{route('front.shop')}}" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-shopping-bag me-2"></i>Alışverişe Başla
                            </a>
                            <a href="{{route('front.home')}}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-home me-2"></i>Anasayfaya Dön
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@section('customJs')
<style>
/* Enhanced Cart Page Styles */
.breadcrumb-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.breadcrumb-item a {
    color: #6c757d;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: var(--bs-primary);
}

.breadcrumb-item.active {
    color: var(--bs-primary);
    font-weight: 600;
}

/* Cart Header */
.cart-header {
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 1rem;
}

.cart-header h2 {
    color: #2c3e50;
}

/* Cart Item Cards */
.cart-item-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    padding: 1.5rem;
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.cart-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}



/* Product Details */
.product-title a {
    color: #2c3e50;
    transition: color 0.3s ease;
}

.product-title a:hover {
    color: var(--bs-primary);
}

.product-meta {
    font-size: 0.875rem;
    color: #6c757d;
}

.stock-info {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.5rem;
    background: #e8f5e8;
    color: #198754;
    border-radius: 20px;
    font-size: 0.75rem;
}

/* Price Info */
.price-amount {
    font-size: 1.1rem;
    color: var(--bs-primary);
}

/* Quantity Controls */
.quantity-input-group {
    display: flex;
    align-items: center;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.quantity-btn {
    border: none;
    padding: 0.5rem 0.75rem;
    background: #f8f9fa;
    color: #6c757d;
    transition: all 0.3s ease;
}

.quantity-btn:hover:not(:disabled) {
    background: var(--bs-primary);
    color: white;
}

.quantity-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.quantity-input {
    border: none;
    text-align: center;
    max-width: 60px;
    background: white;
    font-weight: 600;
}

.quantity-input:focus {
    box-shadow: none;
    border: 2px solid var(--bs-primary);
}

/* Stock Badges */
.out-of-stock-badge, .insufficient-stock-badge {
    text-align: center;
}

.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
}

/* Total Price */
.total-price {
    font-size: 1.1rem;
}

/* Remove Button */
.remove-button .btn {
    width: 35px;
    height: 35px;
    transition: all 0.3s ease;
}

.remove-button .btn:hover {
    transform: scale(1.1);
    background: #dc3545;
    color: white;
}

/* Cart Summary Card */
.cart-summary-card {
    position: sticky;
    top: 100px;
}

.cart-summary-card .card {
    border-radius: 15px;
    overflow: hidden;
}

.cart-summary-card .card-header {
    background: linear-gradient(135deg, var(--bs-primary) 0%, #0056b3 100%);
}

.summary-items .summary-item {
    transition: all 0.3s ease;
}

.summary-items .summary-item:hover {
    background: #f8f9fa;
    border-radius: 8px;
    padding-left: 0.5rem;
    padding-right: 0.5rem;
}

.checkout-section .btn {
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.checkout-section .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.continue-shopping a {
    transition: color 0.3s ease;
}

.continue-shopping a:hover {
    color: var(--bs-primary) !important;
}

/* Empty Cart */
.empty-cart-container {
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-cart-card {
    background: white;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    max-width: 500px;
    width: 100%;
}

.empty-cart-icon {
    color: #dee2e6;
}

.empty-cart-actions .btn {
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.empty-cart-actions .btn:hover {
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .cart-item-card {
        padding: 1rem;
    }
    

    
    .quantity-input-group {
        max-width: 120px;
        margin: 0 auto;
    }
    
    .cart-summary-card {
        position: static;
        margin-top: 2rem;
    }
    
    .empty-cart-card {
        padding: 2rem;
        margin: 1rem;
    }
}

/* Animation Classes */
.cart-item-card {
    animation: slideInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(30px);
}

.cart-item-card:nth-child(1) { animation-delay: 0.1s; }
.cart-item-card:nth-child(2) { animation-delay: 0.2s; }
.cart-item-card:nth-child(3) { animation-delay: 0.3s; }
.cart-item-card:nth-child(4) { animation-delay: 0.4s; }

@keyframes slideInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Loading States */
.quantity-input:disabled {
    background: #f8f9fa;
    cursor: not-allowed;
}

/* Hover Effects */
.cart-item-card:hover {
    border-color: var(--bs-primary);
}

.summary-item:hover {
    transform: translateX(5px);
}
</style>

<script>
$(document).ready(function() {
    // Enhanced quantity controls
    $('.plus-btn').click(function(){
        var qtyElement = $(this).siblings('.quantity-input');
        var qtyValue = parseInt(qtyElement.val());
        var maxQty = 10; // Maximum quantity limit
        
        if (qtyValue < maxQty) {
            qtyElement.val(qtyValue + 1);
            var rowId = $(this).data('id');
            var newQty = qtyElement.val();
            updateCart(rowId, newQty);
        } else {
            showToast('Maksimum miktar 10 adet olabilir.', 'warning');
        }
    });

    $('.minus-btn').click(function(){
        var qtyElement = $(this).siblings('.quantity-input');
        var qtyValue = parseInt(qtyElement.val());
        
        if (qtyValue > 1) {
            qtyElement.val(qtyValue - 1);
            var rowId = $(this).data('id');
            var newQty = qtyElement.val();
            updateCart(rowId, newQty);
        } else {
            showToast('Miktar 1\'den az olamaz.', 'warning');
        }
    });

    // Direct input change
    $('.quantity-input').on('change', function() {
        var qtyValue = parseInt($(this).val());
        var rowId = $(this).data('row-id');
        
        if (qtyValue < 1) {
            $(this).val(1);
            qtyValue = 1;
        } else if (qtyValue > 10) {
            $(this).val(10);
            qtyValue = 10;
        }
        
        updateCart(rowId, qtyValue);
    });

    // Enhanced update cart function
    function updateCart(rowId, qty) {
        // Show loading state
        $('.quantity-input[data-row-id="' + rowId + '"]').prop('disabled', true);
        
        $.ajax({
            url: '{{route("front.updateCart")}}',
            type: 'post',
            data: {rowId: rowId, qty: qty},
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    showToast('Sepet başarıyla güncellendi!', 'success');
                    setTimeout(function() {
                        window.location.href = '{{route("front.cart")}}';
                    }, 1000);
                } else {
                    showToast(response.message || 'Güncelleme başarısız!', 'error');
                }
            },
            error: function() {
                showToast('Bir hata oluştu!', 'error');
            },
            complete: function() {
                $('.quantity-input[data-row-id="' + rowId + '"]').prop('disabled', false);
            }
        });
    }

    // Enhanced delete item function
    window.deleteItem = function(rowId) {
        Swal.fire({
            title: 'Emin misiniz?',
            text: "Bu ürünü sepetten kaldırmak istediğinize emin misiniz?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Evet, Kaldır',
            cancelButtonText: 'İptal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{route("front.deleteItem.cart")}}',
                    type: 'post',
                    data: {rowId: rowId},
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            showToast('Ürün sepetten kaldırıldı!', 'success');
                            setTimeout(function() {
                                window.location.href = '{{route("front.cart")}}';
                            }, 1000);
                        } else {
                            showToast(response.message || 'Kaldırma başarısız!', 'error');
                        }
                    },
                    error: function() {
                        showToast('Bir hata oluştu!', 'error');
                    }
                });
            }
        });
    };

    // Toast notification function
    function showToast(message, type = 'info') {
        const toastClass = type === 'success' ? 'bg-success' : 
                          type === 'error' ? 'bg-danger' : 
                          type === 'warning' ? 'bg-warning' : 'bg-info';
        
        const toast = $(`
            <div class="toast align-items-center text-white ${toastClass} border-0 position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999;" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);
        
        $('body').append(toast);
        const bsToast = new bootstrap.Toast(toast[0]);
        bsToast.show();
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            toast.remove();
        }, 5000);
    }

    // Smooth scroll to top when updating cart
    $('html, body').animate({
        scrollTop: 0
    }, 500);
});
</script>
@endsection
