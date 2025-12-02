@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="auth-container">
    <div class="auth-card animate-on-scroll">
        <div class="auth-header">
            <h2 class="auth-title">Создайте аккаунт</h2>
            <p class="auth-subtitle">Зарегистрируйтесь для доступа ко всем функциям</p>
        </div>
        
        <div class="auth-body">
            <form id="register-form" class="auth-form">
                @csrf
                <div class="mb-4">
                    <label for="name" class="form-label">
                        <i class="bi bi-person me-2 text-primary"></i>Имя
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Ваше имя" required>
                    </div>
                    <span class="text-danger small mt-1 d-block" id="name-error"></span>
                </div>
                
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
                        <i class="bi bi-person-plus me-2"></i>Зарегистрироваться
                    </button>
                </div>
                
                <div class="text-center auth-footer">
                    <p class="mb-0">Уже есть аккаунт? <a href="{{ route('login') }}" class="text-decoration-none">Войти</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('register-form');
    
    registerForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Add loading state
        const submitBtn = registerForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Регистрация...';
        
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        };
        
        try {
            const response = await fetch('/api/auth/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (response.status === 201) {
                // Success animation
                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Успешно!';
                submitBtn.classList.add('btn-success');
                
                alert('Регистрация прошла успешно! Теперь вы можете войти.');
                
                setTimeout(() => {
                    window.location.href = '{{ route("login") }}';
                }, 1500);
            } else if (response.status === 422) {
                // Обработка ошибок валидации
                clearErrors();
                
                if (data.errors) {
                    for (const [field, messages] of Object.entries(data.errors)) {
                        const errorElement = document.getElementById(`${field}-error`);
                        if (errorElement) {
                            errorElement.textContent = messages[0];
                            // Add error animation
                            const inputGroup = errorElement.closest('.mb-4');
                            if (inputGroup) {
                                inputGroup.classList.add('was-validated');
                                inputGroup.querySelector('.form-control').classList.add('is-invalid');
                            }
                        }
                    }
                }
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            } else {
                alert('Произошла ошибка при регистрации');
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Произошла ошибка при регистрации');
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
    
    function clearErrors() {
        const errorElements = document.querySelectorAll('.text-danger');
        errorElements.forEach(element => {
            element.textContent = '';
        });
        
        // Remove validation classes
        const inputGroups = document.querySelectorAll('.mb-4');
        inputGroups.forEach(group => {
            group.classList.remove('was-validated');
            const input = group.querySelector('.form-control');
            if (input) {
                input.classList.remove('is-invalid');
            }
        });
    }
    
    // Add real-time validation
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                const errorElement = this.closest('.mb-4').querySelector('.text-danger');
                if (errorElement) {
                    errorElement.textContent = '';
                }
            }
        });
    });
});
</script>
@endsection