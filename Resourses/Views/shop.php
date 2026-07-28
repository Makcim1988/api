<?php
/*<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">📱</div>
                    <div>
                        <h1>API для генерации данных для магазина телефонов</h1>
                    </div>
                </div>
                <p>Простой API для генерации данных для магазина телефонов для учебных и тестовых проектов</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Документация</h2>
                    <div class="description">
                        <p>Этот API предоставляет простой способ получения данных для магазина телефонов. Идеально подходит для учебных проектов, тестирования и прототипирования приложений, где требуется применение данных для магазина телефонов.</p>
                        
                        <p>API не требует аутентификации и полностью бесплатен. Вы можете использовать его в своих проектах без ограничений.</p>
    					
                        <p>Если в API передать GET-параметром специальный токен с именем <strong>token=9f2c7a4e1b8d3f6a0c5e2d7b4a9f8c1e</strong>, то API отдаст данные для магазина телефонов, находящиеся в базе данных. Изображения мобильных телефонов можно получить по ссылкам, которые отдает API.</p>
    					
                    </div>
                    
                    <h3>Основные возможности</h3>
                    <ul class="feature-list">
                        <li>Генерация данных для магазина телефонов</li>
                        <li>Простой HTTP-интерфейс</li>
                        <li>Ответ в формате JSON</li>
                        <li>Не требует аутентификации</li>
                        <li>Бесплатно и без ограничений</li>
                        <li>Поддержка CORS</li>
                    </ul>
                    
                    <h3>Формат ответа</h3>
                        <div class="code-example">
                            <pre><code>
[
  {
    "id": "2",
    "title": "Apple iPhone 16 128GB (Turquoise)",
    "price": "2 350",
    "imgs": "https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_1.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_2.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_3.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_4.jpg, "
  },
  {
    "id": "3",
    "title": "Apple iPhone 16 128GB (pink)",
    "price": "2 350",
    "imgs": "https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-rozovyj_1.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-rozovyj_2.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-rozovyj_3.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-rozovyj_4.jpg, "
  },
  {
    "id": "4",
    "title": "Apple iPhone 16 128GB (ultramarine)",
    "price": "2 350",
    "imgs": "https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-ultramarin_1.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-ultramarin_2.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-ultramarin_3.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-ultramarin_4.jpg, "
  }
]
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
                    <p><code>https://mock.prx.by/shop/api</code></p>
					<a href="https://mock.prx.by/shop/api" class="btn btn-primary">Просмотреть</a>
                    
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
                    <div class="api-icon">📱</div>
                    <div>
                        <h1>API for Generating Phone Store Data</h1>
                    </div>
                </div>
                <p>Simple API for generating phone store data for educational and test projects</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to get phone store data. Perfect for educational projects, testing and prototyping applications where phone store data functionality is required.</p>
                        
                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>
    					
                        <p>If you pass the GET parameter with the special token <strong>token=9f2c7a4e1b8d3f6a0c5e2d7b4a9f8c1e</strong> to the API, it will return phone store data from the database. Mobile phone images can be obtained from the links provided by the API.</p>
    					
                    </div>
                    
                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Generating phone store data</li>
                        <li>Simple HTTP interface</li>
                        <li>JSON response format</li>
                        <li>No authentication required</li>
                        <li>Free and without limitations</li>
                        <li>CORS support</li>
                    </ul>
                    
                    <h3>Response Format</h3>
                        <div class="code-example">
                            <pre><code>
[
  {
    "id": "2",
    "title": "Apple iPhone 16 128GB (Turquoise)",
    "price": "2 350",
    "imgs": "https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_1.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_2.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_3.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-biryuzovyj_4.jpg, "
  },
  {
    "id": "3",
    "title": "Apple iPhone 16 128GB (pink)",
    "price": "2 350",
    "imgs": "https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-rozovyj_1.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-rozovyj_2.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-rozovyj_3.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-rozovyj_4.jpg, "
  },
  {
    "id": "4",
    "title": "Apple iPhone 16 128GB (ultramarine)",
    "price": "2 350",
    "imgs": "https://mock.prx.by/Storage/phones/o/apple-iphone-16-128gb-ultramarin_1.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-ultramarin_2.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-ultramarin_3.jpg, https://mock.ct.ws/Storage/phones/o/apple-iphone-16-128gb-ultramarin_4.jpg, "
  }
]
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
                    <p><code>https://mock.prx.by/shop/api</code></p>
					<a href="https://mock.prx.by/shop/api" class="btn btn-primary">View</a>
                    
                </div>
            </div>
        </div>
    </div>