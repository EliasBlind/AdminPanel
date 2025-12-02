@extends('layouts.app')

@section('title', 'Детальный просмотр товара')
@vite(['resources/css/product.css'])

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <!-- Image Section -->
        <div class="col-lg-6">
            <div class="product-gallery">
                <div class="main-image-container mb-4 position-relative overflow-hidden rounded-4 shadow-sm">
                    <img src="" alt="" class="main-image w-100 h-auto" id="product-main-image" style="aspect-ratio: 1/1; object-fit: contain;">
                    <div class="image-placeholder d-flex flex-column align-items-center justify-content-center text-center p-4" id="image-placeholder">
                        <i class="bi bi-image fs-1 text-muted mb-3"></i>
                        <p class="text-muted mb-0">Изображение товара отсутствует</p>
                    </div>
                </div>
                
                <div class="thumbnails-container d-flex gap-3 overflow-x-auto pb-3 hide-scrollbar">
                    <div class="thumbnail active p-2 bg-white rounded-3 border border-2" data-src="">
                        <i class="bi bi-image fs-4 text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product Info Section -->
        <div class="col-lg-6">
            <div class="product-info">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <h1 class="product-title fw-bold mb-2 fs-2" id="product-title">Загрузка товара...</h1>
                        <div class="product-brand text-muted mb-3">
                            <span class="badge bg-light text-dark border">Wildberries</span>
                        </div>
                    </div>
                    <div class="product-actions ms-3">
                        <button class="btn btn-outline-secondary rounded-circle p-2 mb-2" title="В избранное">
                            <i class="bi bi-heart fs-5"></i>
                        </button>
                        <button class="btn btn-outline-secondary rounded-circle p-2" title="Поделиться">
                            <i class="bi bi-share fs-5"></i>
                        </button>
                    </div>
                </div>
                
                <div class="product-price-section mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-baseline gap-3">
                        <span class="current-price fw-bold fs-1 text-primary" id="product-price-display">0 ₽</span>
                        <span class="original-price text-decoration-line-through text-muted fs-5" id="product-original-price" style="display: none;">0 ₽</span>
                    </div>
                    <div class="text-success mt-2">
                        <i class="bi bi-arrow-down-circle me-1"></i>Цена снижена на 15%
                    </div>
                </div>
                
                <div class="product-description mb-4">
                    <h3 class="h5 fw-bold mb-3">Описание товара</h3>
                    <div class="description-content" id="product-description">
                        <p class="text-muted">Описание будет загружено после получения данных о товаре</p>
                    </div>
                </div>
                
                <div class="product-characteristics mb-4 pb-3 border-bottom">
                    <h3 class="h5 fw-bold mb-3">Характеристики</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="characteristic-item">
                                <span class="char-label text-muted d-block mb-1">Продавец:</span>
                                <span class="char-value fw-medium" id="seller-name">Загрузка...</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="characteristic-item">
                                <span class="char-label text-muted d-block mb-1">Артикул:</span>
                                <span class="char-value fw-medium" id="product-article">WB-123456</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="characteristic-item">
                                <span class="char-label text-muted d-block mb-1">Страна:</span>
                                <span class="char-value fw-medium">Россия</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="characteristic-item">
                                <span class="char-label text-muted d-block mb-1">Бренд:</span>
                                <span class="char-value fw-medium" id="product-brand">Без бренда</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="product-actions-section mb-4">
                    <h3 class="h5 fw-bold mb-3">Количество</h3>
                    <div class="quantity-selector d-flex align-items-center gap-3 mb-4">
                        <button class="btn btn-outline-secondary rounded-circle p-2" id="decrease-qty">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                        <span class="quantity-display fs-4 fw-bold px-3 py-2 bg-light rounded">1</span>
                        <button class="btn btn-outline-secondary rounded-circle p-2" id="increase-qty">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    
                    <div class="d-grid gap-3">
                        <button class="btn btn-primary btn-lg py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-cart-plus fs-4"></i>
                            <span>Добавить в корзину</span>
                        </button>
                        <button class="btn btn-outline-primary btn-lg py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-bag-check fs-4"></i>
                            <span>Купить в 1 клик</span>
                        </button>
                    </div>
                </div>
                
                <div class="product-delivery-info p-4 bg-light rounded-3">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="icon-circle bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px;">
                            <i class="bi bi-truck fs-5"></i>
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Бесплатная доставка</h4>
                            <p class="mb-0 text-muted">При заказе от 1000 ₽ по России</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-circle bg-success text-white d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px;">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <div>
                            <h4 class="h6 fw-bold mb-1">Гарантия качества</h4>
                            <p class="mb-0 text-muted">Возврат товара в течение 14 дней</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <div class="similar-products-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 fw-bold">Похожие товары</h2>
                    <a href="{{ route('content') }}" class="text-primary text-decoration-none fw-medium">
                        Все товары <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row g-4" id="similar-products">
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="product-image-container" style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                            <div class="card-body p-3">
                                <h5 class="card-title fw-bold mb-2 fs-6">Похожий товар 1</h5>
                                <p class="card-text text-muted mb-2 fs-7">Краткое описание товара</p>
                                <p class="card-text fw-bold text-primary mb-0">1 299 ₽</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="product-image-container" style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                            <div class="card-body p-3">
                                <h5 class="card-title fw-bold mb-2 fs-6">Похожий товар 2</h5>
                                <p class="card-text text-muted mb-2 fs-7">Краткое описание товара</p>
                                <p class="card-text fw-bold text-primary mb-0">2 499 ₽</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="product-image-container" style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                            <div class="card-body p-3">
                                <h5 class="card-title fw-bold mb-2 fs-6">Похожий товар 3</h5>
                                <p class="card-text text-muted mb-2 fs-7">Краткое описание товара</p>
                                <p class="card-text fw-bold text-primary mb-0">899 ₽</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="product-image-container" style="height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                            <div class="card-body p-3">
                                <h5 class="card-title fw-bold mb-2 fs-6">Похожий товар 4</h5>
                                <p class="card-text text-muted mb-2 fs-7">Краткое описание товара</p>
                                <p class="card-text fw-bold text-primary mb-0">3 799 ₽</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productId = @json($id);
    
    if (!productId) {
        window.location.href = '{{ route("content") }}';
        return;
    }
    
    loadProductDetails(productId);
    
    // Quantity selector
    const decreaseBtn = document.getElementById('decrease-qty');
    const increaseBtn = document.getElementById('increase-qty');
    const quantityDisplay = document.querySelector('.quantity-display');
    
    let quantity = 1;
    
    decreaseBtn.addEventListener('click', function() {
        if (quantity > 1) {
            quantity--;
            quantityDisplay.textContent = quantity;
        }
    });
    
    increaseBtn.addEventListener('click', function() {
        quantity++;
        quantityDisplay.textContent = quantity;
    });
    
    async function loadProductDetails(id) {
        try {
            const response = await fetch(`/api/products/${id}`);
            const data = await response.json();
            
            if (response.ok) {
                displayProductDetails(data.data);
            } else {
                showError('Товар не найден');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            showError('Произошла ошибка при загрузке товара');
        }
    }
    
    function displayProductDetails(product) {
        // Set title
        document.getElementById('product-title').textContent = product.name || 'Без названия';
        
        // Set price
        const price = parseFloat(product.price || 0);
        const priceFormatted = price.toLocaleString('ru-RU', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        
        document.getElementById('product-price-display').innerHTML = `<i class="bi bi-currency-ruble me-1"></i>${priceFormatted} ₽`;
        
        // Set description
        const descriptionElement = document.getElementById('product-description');
        if (product.description && product.description.trim()) {
            descriptionElement.innerHTML = `<p class="mb-0">${product.description.replace(/\n/g, '<br>')}</p>`;
        } else {
            descriptionElement.innerHTML = '<p class="text-muted mb-0">Подробное описание отсутствует</p>';
        }
        
        // Set seller
        document.getElementById('seller-name').textContent = product.user?.name || 'Продавец не указан';
        
        // Set image
        const imageElement = document.getElementById('product-main-image');
        const placeholderElement = document.getElementById('image-placeholder');
        
        if (product.image) {
            imageElement.src = product.image;
            imageElement.alt = product.name || 'Товар';
            imageElement.style.display = 'block';
            placeholderElement.style.display = 'none';
            
            // Set thumbnail
            const thumbnail = document.querySelector('.thumbnail');
            thumbnail.style.backgroundImage = `url('${product.image}')`;
            thumbnail.style.backgroundSize = 'cover';
            thumbnail.style.backgroundPosition = 'center';
            thumbnail.innerHTML = '';
            thumbnail.dataset.src = product.image;
        } else {
            imageElement.style.display = 'none';
            placeholderElement.style.display = 'flex';
        }
        
        // Add thumbnail click event
        document.querySelector('.thumbnail').addEventListener('click', function() {
            if (this.dataset.src) {
                imageElement.src = this.dataset.src;
                imageElement.style.display = 'block';
                placeholderElement.style.display = 'none';
            }
        });
    }
    
    function showError(message) {
        const productInfo = document.querySelector('.product-info');
        productInfo.innerHTML = `
            <div class="text-center py-5">
                <div class="bg-light rounded-circle d-inline-flex p-4 mb-4">
                    <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
                </div>
                <h2 class="text-danger mb-3">${message}</h2>
                <p class="text-muted mb-4">Пожалуйста, попробуйте позже или вернитесь в каталог</p>
                <a href="{{ route('content') }}" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-arrow-left-circle me-2"></i>Вернуться в каталог
                </a>
            </div>
        `;
    }
});
</script>
@endsection