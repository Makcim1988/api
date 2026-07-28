<?php
/*<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">☁️</div>
                    <div>
                        <h1>API для генерации прогноза погоды</h1>
                    </div>
                </div>
                <p>Простой API для генерации прогноза погоды для учебных и тестовых проектов</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Документация</h2>
                    <div class="description">
                        <p>Этот API предоставляет простой способ получения прогноза погоды. Идеально подходит для учебных проектов, тестирования и прототипирования приложений, где требуется применение гороскопов.</p>
                        
                        <p>API не требует аутентификации и полностью бесплатен. Вы можете использовать его в своих проектах без ограничений.</p>
    					
                        <p>Если в API передать GET-параметры с именами 'date' и 'city', то API отдаст прогноз погоды для заданных города и даты.</p>
                    </div>
                    
                    <h3>Основные возможности</h3>
                    <ul class="feature-list">
                        <li>Генерация прогноза погоды</li>
                        <li>Простой HTTP-интерфейс</li>
                        <li>Ответ в формате JSON</li>
                        <li>Не требует аутентификации</li>
                        <li>Бесплатно и без ограничений</li>
                        <li>Поддержка CORS</li>
                    </ul>
                    
                    <h3>Формат ответа</h3>
                        <div class="code-example">
                            <pre><code>
    {
    "city": "Minsk",
    "date": "23.11.2025",
    "temperature": {
        "min": 3,
        "max": 6
    },
    "condition": "Fog",
    "wind": {
        "speed_kph": 16,
        "direction": "N"
    },
    "humidity_percent": 95
}
                            </code></pre>
                        </div>
                </section>
            
            </div>
            
            <div class="sidebar">
                <div class="info-card">
                    <h3>Информация об API</h3>
                    <div class="info-item">
                        <span class="info-label">Аутентификация:</span>
                        <span class="info-value">Не требуется</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">HTTPS:</span>
                        <span class="info-value">Да</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">CORS:</span>
                        <span class="info-value">Да</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Формат данных:</span>
                        <span class="info-value">JSON</span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h3>Базовый URL</h3>
                    <p><code>https://mock.prx.by/weather/api?city=Minsk&date=25.10.2025</code></p>
					<a href="https://mock.prx.by/weather/api?city=Minsk&date=25.10.2025" class="btn btn-primary">Просмотреть</a>
                </div>
            </div>
        </div>
    </div>
    */
    ?>

<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">☁️</div>
                    <div>
                        <h1>API for Generating Weather Forecast</h1>
                    </div>
                </div>
                <p>Simple API for generating weather forecasts for educational and test projects</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to get weather forecasts. Perfect for educational projects, testing and prototyping applications where weather forecast functionality is required.</p>
                        
                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>
    					
                        <p>If you pass GET parameters named 'date' and 'city' to the API, it will return the weather forecast for the specified city and date.</p>
                    </div>
                    
                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Generating weather forecasts</li>
                        <li>Simple HTTP interface</li>
                        <li>JSON response format</li>
                        <li>No authentication required</li>
                        <li>Free and without limitations</li>
                        <li>CORS support</li>
                    </ul>
                    
                    <h3>Response Format</h3>
                        <div class="code-example">
                            <pre><code>
    {
    "city": "Minsk",
    "date": "23.11.2025",
    "temperature": {
        "min": 3,
        "max": 6
    },
    "condition": "Fog",
    "wind": {
        "speed_kph": 16,
        "direction": "N"
    },
    "humidity_percent": 95
}
                            </code></pre>
                        </div>
                </section>
            
            </div>
            
            <div class="sidebar">
                <div class="info-card">
                    <h3>API Information</h3>
                    <div class="info-item">
                        <span class="info-label">Authentication:</span>
                        <span class="info-value">Not required</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">HTTPS:</span>
                        <span class="info-value">Yes</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">CORS:</span>
                        <span class="info-value">Yes</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Data Format:</span>
                        <span class="info-value">JSON</span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h3>Base URL</h3>
                    <p><code>https://mock.prx.by/weather/api?city=Minsk&date=25.10.2025</code></p>
					<a href="https://mock.prx.by/weather/api?city=Minsk&date=25.10.2025" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
    </div>