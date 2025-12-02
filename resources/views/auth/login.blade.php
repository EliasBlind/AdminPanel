@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="auth-container">
    <div class="auth-card animate-on-scroll">
        <div class="auth-header">
            <h2 class="auth-title">Добро пожаловать!</h2>
            <p class="auth-subtitle">Войдите в свой аккаунт</p>
        </div>
        
        <div class="auth-body">
            <form id="login-form" class="auth-form">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope me-2 text-primary"></i>Email
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control" placeholder="example@email.com" required>
                    </div>
                    <span class="text-danger small mt-1 d-block" id="email-error"></span>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock me-2 text-primary"></i>Пароль
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <span class="text-danger small mt-1 d-block" id="password-error"></span>
                </div>
                
                <div class="d-grid mb-4">
                    <button type="submit" class="auth-button">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Войти в аккаунт
                    </button>
                </div>
                
                <div class="text-center auth-footer">
                    <p class="mb-0">Нет аккаунта? <a href="{{ route('register') }}" class="text-decoration-none">Создать аккаунт</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Add loading state
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Вход...';
        
        const formData = {
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        };
        
        try {
            const response = await fetch('/api/auth/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (response.ok) {
                localStorage.setItem('auth_token', data.access_token);
                localStorage.setItem('user_role', data.role);
                
                // Success animation
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Успешно!';
                submitBtn.classList.add('btn-success');
                
                setTimeout(() => {
                    window.location.href = '{{ route("admin") }}';
                }, 1000);
            } else {
                if (data.error) {
                    alert('Ошибка: ' + data.error);
                }
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при входе');
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
});
</script>
@endsection