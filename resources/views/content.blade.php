@extends('layouts.app')

@section('title', 'Товары')

@section('content')
<div class="content-container">
    <h1 class="page-title text-center mb-4">Все товары</h1>
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="products-container">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
    
    async function loadProducts() {
        try {
            const response = await fetch('/api/products');
            const data = await response.json();
            
            if (response.ok) {
                displayProducts(data.data);
            } else {
                console.error('Ошибка при загрузке товаров:', data);
                document.getElementById('products-container').innerHTML = `
                    <div class="col">
                        <div class="alert alert-danger text-center">
                            <i class="bi bi-exclamation-triangle me-2"></i>Ошибка при загрузке товаров
                        </div>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Ошибка:', error);
            document.getElementById('products-container').innerHTML = `
                <div class="col">
                    <div class="alert alert-danger text-center">
                        <i class="bi bi-exclamation-triangle me-2"></i>Произошла ошибка при загрузке товаров
                    </div>
                </div>
            `;
        }
    }
    
    function displayProducts(products) {
        const container = document.getElementById('products-container');
        
        if (products.length === 0) {
            container.innerHTML = `
                <div class="col">
                    <div class="text-center py-5">
                        <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
                        <p class="mt-3 text-muted">Товары не найдены</p>
                    </div>
                </div>
            `;
            return;
        }
        
        container.innerHTML = products.map(product => `
            <div class="col">
                <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden product-card" 
                     onclick="openProductModal(${product.id})" style="cursor: pointer;">
                    ${product.image ? 
                        `<img src="${product.image}" alt="${product.name}" class="card-img-top" style="height: 180px; object-fit: cover;">` : 
                        `<div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                            <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                         </div>`}
                    <div class="card-body p-3">
                        <h5 class="card-title fw-bold mb-2">${product.name}</h5>
                        <p class="card-text text-muted mb-3" style="min-height: 60px;">
                            ${product.description ? 
                                (product.description.length > 80 ? 
                                 product.description.substring(0, 80) + '...' : 
                                 product.description) : 
                                '<span class="text-muted fst-italic">Описание отсутствует</span>'}
                        </p>
                        <p class="card-text fw-bold text-primary fs-4 mb-0">${product.price} руб.</p>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    window.openProductModal = function(productId) {
        window.location.href = '/product/' + productId;
    };
});
</script>

@endsection