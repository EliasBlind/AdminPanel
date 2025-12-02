<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Wildberries</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <!-- Quick admin access button (appears when token exists) -->
    <div class="admin-quick-access" id="admin-quick-access" style="display: none; transform: translateY(-20px); opacity: 0;">
        <a href="/admin" class="btn admin-quick-access-btn shadow-sm">
            <i class="bi bi-speedometer2 me-1"></i>Админ-панель
        </a>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-basket me-2"></i>Wild<span class="text-warning">berries</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('admin') }}" class="nav-link">
                                <i class="bi bi-shield-lock me-1"></i>Админ-панель
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('content') }}" class="nav-link">
                                <i class="bi bi-grid-3x3-gap me-1"></i>Товары
                            </a>
                        </li>
                        <li class="nav-item">
                            <button id="logout-btn" class="btn btn-logout">
                                <i class="bi bi-box-arrow-right me-1"></i>Выйти
                            </button>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Войти
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link">
                                <i class="bi bi-person-plus me-1"></i>Регистрация
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });

            // Animation on scroll
            const elements = document.querySelectorAll('.animate-on-scroll');
            elements.forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            });
            
            setTimeout(() => {
                elements.forEach((element, index) => {
                    setTimeout(() => {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }, 300);
            
            // Check for auth token and show admin button
            const adminBtnContainer = document.getElementById('admin-quick-access');
            const token = localStorage.getItem('auth_token');
            
            if (token) {
                adminBtnContainer.style.display = 'block';
                setTimeout(() => {
                    adminBtnContainer.style.transform = 'translateY(0)';
                    adminBtnContainer.style.opacity = '1';
                }, 100);
            }
            
            // Handle logout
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
                            
                            // Hide admin button smoothly
                            adminBtnContainer.style.transform = 'translateY(-20px)';
                            adminBtnContainer.style.opacity = '0';
                            setTimeout(() => {
                                adminBtnContainer.style.display = 'none';
                            }, 300);
                            
                            // Show logout animation
                            document.body.innerHTML = `
                                <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                                            <span class="visually-hidden">Выход...</span>
                                        </div>
                                        <p class="mt-3 fs-4 text-muted">Выход из системы...</p>
                                    </div>
                                </div>
                            `;
                            
                            setTimeout(() => {
                                window.location.href = '/login';
                            }, 1500);
                        }).catch(error => {
                            console.error('Ошибка при выходе:', error);
                            localStorage.removeItem('auth_token');
                            localStorage.removeItem('user_role');
                            window.location.href = '/login';
                        });
                    } else {
                        window.location.href = '/login';
                    }
                });
            }
            
            // Check auth status for protected pages
            const protectedPages = ['/admin', '/admin/', '/product'];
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
    </script>
</body>
</html>