document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            const token = localStorage.getItem('auth_token');
            
            if (token) {
                fetch('/api/auth/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token
                    }
                }).then(() => {
                    localStorage.removeItem('auth_token');
                    localStorage.removeItem('user_role');
                    window.location.href = '/login';
                });
            } else {
                window.location.href = '/login';
            }
        });
    }
    
    const protectedPages = ['/admin', '/admin/panel'];
    const currentPath = window.location.pathname;
    
    if (protectedPages.some(page => currentPath.startsWith(page))) {
        const token = localStorage.getItem('auth_token');
        
        if (!token) {
            window.location.href = '/login';
            return;
        }

        fetch('/api/auth/user', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token
            }
        }).then(response => {
            if (!response.ok) {
                localStorage.removeItem('auth_token');
                localStorage.removeItem('user_role');
                window.location.href = '/login';
            }
        }).catch(error => {
            console.error('Ошибка при проверке токена:', error);
            localStorage.removeItem('auth_token');
            localStorage.removeItem('user_role');
            window.location.href = '/login';
        });
    }
});

window.productAPI = {
    getAllProducts: async function() {
        try {
            const response = await fetch('/api/products');
            const data = await response.json();
            
            if (response.ok) {
                return data.data;
            } else {
                throw new Error(data.message || 'Ошибка при загрузке товаров');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            throw error;
        }
    },
    
    getUserProducts: async function() {
        const token = localStorage.getItem('auth_token');
        if (!token) throw new Error('Требуется авторизация');
        
        try {
            const response = await fetch('/api/user/products', {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });
            const data = await response.json();
            
            if (response.ok) {
                return data.data;
            } else {
                throw new Error(data.message || 'Ошибка при загрузке товаров');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            throw error;
        }
    },
    
    createProduct: async function(productData) {
        const token = localStorage.getItem('auth_token');
        if (!token) throw new Error('Требуется авторизация');
        
        try {
            const response = await fetch('/api/products', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify(productData)
            });
            const data = await response.json();
            
            if (response.ok) {
                return data;
            } else {
                throw new Error(data.message || 'Ошибка при создании товара');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            throw error;
        }
    },
    
    // Удалить продукт
    deleteProduct: async function(productId) {
        const token = localStorage.getItem('auth_token');
        if (!token) throw new Error('Требуется авторизация');
        
        try {
            const response = await fetch(`/api/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            });
            
            if (response.ok) {
                return { success: true };
            } else {
                const data = await response.json();
                throw new Error(data.error || 'Ошибка при удалении товара');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            throw error;
        }
    }
};