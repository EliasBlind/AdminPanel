@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="admin-container animate-on-scroll">
    <div class="text-center mb-4">
        <h1 class="page-title">
            <i class="bi bi-speedometer2 me-2 text-primary"></i>Админ-панель
        </h1>
        <p class="text-muted">Управление вашими товарами и настройками</p>
    </div>
    
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="admin-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0" id="form-title">Добавить новый товар</h2>
                    <span class="badge bg-primary fs-6" id="product-count">0 товаров</span>
                </div>
                
                <form id="product-form" class="product-form">
                    @csrf
                    <input type="hidden" id="product-id" name="id">
                    
                    <div class="mb-3">
                        <label for="product-name" class="form-label">Название товара <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" id="product-name" name="name" class="form-control" placeholder="Введите название товара" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="product-description" class="form-label">Описание</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <textarea id="product-description" name="description" class="form-control" rows="3" placeholder="Введите описание товара"></textarea>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="product-price" class="form-label">Цена (руб.) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-ruble"></i></span>
                            <input type="number" id="product-price" name="price" class="form-control" step="0.01" min="0.01" placeholder="Введите цену" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="product-image" class="form-label">URL изображения</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-image"></i></span>
                            <input type="text" id="product-image" name="image" class="form-control" placeholder="https://example.com/image.jpg">
                        </div>
                        <div class="form-text text-muted">
                            <small>Поддерживаются форматы: JPG, PNG, GIF. Рекомендуемый размер: 400x400px</small>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg py-2" id="submit-button">
                            <i class="bi bi-plus-circle me-2"></i>Добавить товар
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="cancel-button" style="display: none;">
                            <i class="bi bi-x-circle me-2"></i>Отменить редактирование
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="admin-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="section-title mb-0">Ваши товары</h2>
                    <button class="btn btn-sm btn-outline-primary" onclick="loadUserProducts()">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
                
                <div class="position-relative" id="products-loading">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Загрузка...</span>
                        </div>
                        <p class="mt-2 text-muted">Загрузка товаров...</p>
                    </div>
                </div>
                
                <div id="user-products" class="products-grid">
                    <!-- Товары будут загружены здесь -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
        window.location.href = '{{ route("login") }}';
        return;
    }
    
    // Hide loading spinner after 1 second
    setTimeout(() => {
        document.getElementById('products-loading').style.display = 'none';
    }, 1000);
    
    loadUserProducts();
    
    const productForm = document.getElementById('product-form');
    productForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submit-button');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>' + (document.getElementById('product-id').value ? 'Обновление...' : 'Добавление...');
        
        const productId = document.getElementById('product-id').value;
        const formData = {
            name: document.getElementById('product-name').value,
            description: document.getElementById('product-description').value,
            price: parseFloat(document.getElementById('product-price').value),
            image: document.getElementById('product-image').value
        };
        
        try {
            let response;
            if (productId) {
                response = await fetch(`/api/products/${productId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify(formData)
                });
            } else {
                response = await fetch('/api/products', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify(formData)
                });
            }
            
            const data = await response.json();
            
            if (response.ok) {
                // Success toast notification
                showToast(productId ? 'Товар успешно обновлен!' : 'Товар успешно добавлен!', 'success');
                
                resetForm();
                loadUserProducts();
            } else {
                showToast('Ошибка: ' + (data.message || data.error || 'Неизвестная ошибка'), 'danger');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            showToast('Произошла ошибка при ' + (productId ? 'обновлении' : 'добавлении') + ' товара', 'danger');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
    
    document.getElementById('cancel-button').addEventListener('click', function() {
        resetForm();
    });
    
    async function loadUserProducts() {
        const productsContainer = document.getElementById('user-products');
        const loadingContainer = document.getElementById('products-loading');
        const productCount = document.getElementById('product-count');
        
        // Show loading
        loadingContainer.style.display = 'block';
        productsContainer.innerHTML = '';
        productCount.textContent = '0 товаров';
        
        try {
            const response = await fetch('/api/user/products', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });
            
            const data = await response.json();
            
            if (response.ok) {
                displayUserProducts(data.data);
                productCount.textContent = `${data.data.length} ${getRussianPlural(data.data.length, ['товар', 'товара', 'товаров'])}`;
            } else {
                console.error('Ошибка при загрузке товаров:', data);
                productsContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger text-center">
                            <i class="bi bi-exclamation-triangle me-2"></i>Ошибка при загрузке товаров
                        </div>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Ошибка:', error);
            productsContainer.innerHTML = `
                <div class="col-12">
                    <div class="alert alert-danger text-center">
                        <i class="bi bi-exclamation-triangle me-2"></i>Произошла ошибка при загрузке товаров
                    </div>
                </div>
            `;
        } finally {
            // Hide loading after delay for better UX
            setTimeout(() => {
                loadingContainer.style.display = 'none';
            }, 500);
        }
    }
    
    function displayUserProducts(products) {
        const container = document.getElementById('user-products');
        
        if (products.length === 0) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="text-center py-5 bg-light rounded-3">
                        <i class="bi bi-bag-x text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">У вас пока нет товаров</h4>
                        <p class="text-muted">Добавьте свой первый товар, используя форму слева</p>
                    </div>
                </div>
            `;
            return;
        }
        
        container.innerHTML = products.map(product => `
            <div class="col animate-on-scroll" style="animation-delay: ${Math.random() * 0.5}s">
                <div class="card h-100 shadow-sm border-0 rounded-3 overflow-hidden product-card">
                    <div class="product-image-container">
                        ${product.image ? 
                            `<img src="${product.image}" alt="${product.name}" class="product-image">` : 
                            `<div class="d-flex align-items-center justify-content-center h-100 w-100">
                                <i class="bi bi-image fs-1 text-muted"></i>
                             </div>`}
                    </div>
                    <div class="card-body p-3">
                        <h5 class="card-title fw-bold mb-2">${product.name}</h5>
                        <p class="card-text text-muted mb-2" style="min-height: 60px;">
                            ${product.description ? (product.description.length > 60 ? product.description.substring(0, 60) + '...' : product.description) : 'Нет описания'}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary fs-6">${product.price} ₽</span>
                            <span class="badge bg-success">${product.created_at ? new Date(product.created_at).toLocaleDateString('ru-RU') : 'Нет данных'}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top p-3">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary btn-sm" onclick="editProduct(${product.id})">
                                <i class="bi bi-pencil me-1"></i>Редактировать
                            </button>
                            <button class="btn btn-outline-danger btn-sm" onclick="deleteProduct(${product.id})">
                                <i class="bi bi-trash me-1"></i>Удалить
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    window.deleteProduct = async function(productId) {
        if (!confirm('Вы уверены, что хотите удалить этот товар? Это действие нельзя отменить!')) {
            return;
        }
        
        try {
            const response = await fetch(`/api/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });
            
            if (response.ok) {
                showToast('Товар успешно удален!', 'success');
                loadUserProducts();
            } else {
                const data = await response.json();
                showToast('Ошибка при удалении товара: ' + (data.error || 'Неизвестная ошибка'), 'danger');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            showToast('Произошла ошибка при удалении товара', 'danger');
        }
    };
    
    window.editProduct = async function(productId) {
        try {
            const response = await fetch(`/api/products/${productId}`, {
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });
            
            const data = await response.json();
            
            if (response.ok) {
                const product = data.data;
                
                document.getElementById('product-id').value = product.id;
                document.getElementById('product-name').value = product.name;
                document.getElementById('product-description').value = product.description || '';
                document.getElementById('product-price').value = product.price;
                document.getElementById('product-image').value = product.image || '';
                
                document.getElementById('form-title').innerHTML = '<i class="bi bi-pencil-square me-2 text-warning"></i>Редактировать товар';
                document.getElementById('submit-button').innerHTML = '<i class="bi bi-save me-2"></i>Сохранить изменения';
                document.getElementById('submit-button').classList.replace('btn-primary', 'btn-warning');
                document.getElementById('cancel-button').style.display = 'block';
                
                // Scroll to form with animation
                document.querySelector('.admin-section:first-child').scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                showToast('Ошибка при загрузке товара: ' + (data.message || 'Неизвестная ошибка'), 'danger');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            showToast('Произошла ошибка при загрузке товара', 'danger');
        }
    };
    
    function resetForm() {
        document.getElementById('product-id').value = '';
        document.getElementById('product-form').reset();
        document.getElementById('form-title').innerHTML = '<i class="bi bi-plus-circle me-2 text-primary"></i>Добавить новый товар';
        document.getElementById('submit-button').innerHTML = '<i class="bi bi-plus-circle me-2"></i>Добавить товар';
        document.getElementById('submit-button').classList.replace('btn-warning', 'btn-primary');
        document.getElementById('cancel-button').style.display = 'none';
    }
    
    function showToast(message, type) {
        // Create toast element
        const toastId = 'toast-' + Date.now();
        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', toastHTML);
        
        // Initialize and show toast
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, {
            autohide: true,
            delay: 3000
        });
        
        toast.show();
        
        // Remove toast from DOM after it's hidden
        toastElement.addEventListener('hidden.bs.toast', function() {
            toastElement.remove();
        });
    }
    
    function getRussianPlural(number, titles) {
        const cases = [2, 0, 1, 1, 1, 2];
        return titles[(number % 100 > 4 && number % 100 < 20) ? 2 : cases[(number % 10 < 5) ? number % 10 : 5]];
    }
});
</script>

@endsection