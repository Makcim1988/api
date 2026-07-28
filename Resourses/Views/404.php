<?php
/*<div class="container">
    <!-- 404 Header -->
    <div class="api-header">
        <div class="api-info">
            <div class="api-title">
                <div class="api-icon">❌</div>
                <div>
                    <h1>404 - Страница не найдена</h1>
                </div>
            </div>
            <p>Запрашиваемая страница не существует или была перемещена</p>
        </div>
    </div>

    <!-- 404 Content -->
    <div class="api-details">
        <div class="main-content">
            <section id="error-info">
                <h2 class="section-title">Что случилось?</h2>
                <div class="description">
                    <p>Возможно, вы перешли по устаревшей ссылке или ввели неправильный адрес.</p>
                    <p>Пока вы здесь, можете ознакомиться с нашим API для магазина телефонов.</p>
                </div>
                
                <h3>Что можно сделать?</h3>
                <ul class="feature-list">
                    <li>Проверить правильность введенного URL-адреса</li>
                    <li>Перейти на главную страницу</li>
                    <li>Ознакомиться с документацией API</li>
                    <li>Вернуться к предыдущей странице</li>
                </ul>
                
                <div class="error-actions">
                    <a href="/" class="btn btn-primary">На главную</a>
                    <a href="https://code.mu" class="btn btn-secondary">API документация</a>
                    <button onclick="history.back()" class="btn btn-outline">Назад</button>
                </div>
            </section>
        </div>
        
        <div class="sidebar">
            <div class="info-card">
                <h3>Полезные ссылки</h3>
                <div class="info-item">
                    <span class="info-label">Главная страница:</span>
                    <a href="/" class="info-value">Перейти</a>
                </div>
                <div class="info-item">
                    <span class="info-label">API документация:</span>
                    <a href="https://code.mu" class="info-value">Перейти</a>
                </div>
            </div>
            
            <div class="info-card">
                <h3>Техническая информация</h3>
                <div class="info-item">
                    <span class="info-label">Статус:</span>
                    <span class="info-value error">404 Not Found</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Время:</span>
                    <span class="info-value" id="current-time"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('current-time').textContent = new Date().toLocaleString('ru-RU');
</script>
?>
*/
    
<div class="container">
    <!-- 404 Header -->
    <div class="api-header">
        <div class="api-info">
            <div class="api-title">
                <div class="api-icon">❌</div>
                <div>
                    <h1>404 - Page Not Found</h1>
                </div>
            </div>
            <p>The requested page does not exist or has been moved</p>
        </div>
    </div>

    <!-- 404 Content -->
    <div class="api-details">
        <div class="main-content">
            <section id="error-info">
                <h2 class="section-title">What happened?</h2>
                <div class="description">
                    <p>You may have followed an outdated link or entered an incorrect address.</p>
                    <p>While you're here, you can check out our phone store API.</p>
                </div>
                
                <h3>What can you do?</h3>
                <ul class="feature-list">
                    <li>Check the correctness of the entered URL</li>
                    <li>Go to the home page</li>
                    <li>Check out the API documentation</li>
                    <li>Return to the previous page</li>
                </ul>
                
                <div class="error-actions">
                    <a href="/" class="btn btn-primary">Home</a>
                    <a href="https://code.mu" class="btn btn-secondary">API Documentation</a>
                    <button onclick="history.back()" class="btn btn-outline">Back</button>
                </div>
            </section>
        </div>
        
        <div class="sidebar">
            <div class="info-card">
                <h3>Useful Links</h3>
                <div class="info-item">
                    <span class="info-label">Home page:</span>
                    <a href="/" class="info-value">Go</a>
                </div>
                <div class="info-item">
                    <span class="info-label">API Documentation:</span>
                    <a href="https://code.mu" class="info-value">Go</a>
                </div>
            </div>
            
            <div class="info-card">
                <h3>Technical Information</h3>
                <div class="info-item">
                    <span class="info-label">Status:</span>
                    <span class="info-value error">404 Not Found</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Time:</span>
                    <span class="info-value" id="current-time"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('current-time').textContent = new Date().toLocaleString('en-US');
</script>