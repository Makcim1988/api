<?php
/*<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">📰</div>
                    <div>
                        <h1>API для получения новостей в формате XML</h1>
                    </div>
                </div>
                <p>API для получения новостей в формате XML для учебных и тестовых проектов</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Документация</h2>
                    <div class="description">
                        <p>Этот API предоставляет простой способ получения новостей в формате XML. Идеально подходит для учебных проектов, тестирования и прототипирования приложений.</p>
                        
                        <p>API не требует аутентификации и полностью бесплатен. Вы можете использовать его в своих проектах без ограничений.</p>
    					
                        <p>Если в API передать GET-параметром дату в формате "ДД.ММ.ГГГГ", то API отдаст новость на эту дату. Без GET-параметра API отдает новость на сегодня</p>
    					
                    </div>
                    
                    <h3>Основные возможности</h3>
                    <ul class="feature-list">
                        <li>Получение новостей в формате XML</li>
                        <li>Простой HTTP-интерфейс</li>
                        <li>Ответ в формате XML</li>
                        <li>Не требует аутентификации</li>
                        <li>Бесплатно и без ограничений</li>
                        <li>Поддержка CORS</li>
                    </ul>
                    
                    <h3>Формат ответа</h3>
                        <div class="code-example">
                            <pre><code>
&lt;article id="15"&gt;
    &lt;title&gt;Virtual Reality Therapy Cures Phobias&lt;/title&gt;
    &lt;summary&gt;New VR treatment shows 95% success rate in overcoming fears&lt;/summary&gt;
    &lt;content&gt;Clinical trials of virtual reality exposure therapy have demonstrated remarkable success in treating phobias. 
    Patients can gradually confront their fears in controlled digital environments.&lt;/content&gt;
    &lt;author&gt;Dr. Amanda Foster&lt;/author&gt;
    &lt;category&gt;Health&lt;/category&gt;
    &lt;date&gt;15.11.2025&lt;/date&gt;
&lt;/article&gt;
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
                        <span class="info-value">XML</span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h3>Базовый URL</h3>
                    <p><code>https://mock.prx.by/news/api?date=15.11.2025</code></p>
					<a href="https://mock.prx.by/news/api?date=15.11.2025" class="btn btn-primary">Просмотреть</a>
                    
                </div>
            </div>
        </div>
    </div>*/
?>

<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">📰</div>
                    <div>
                        <h1>API for Getting News in XML Format</h1>
                    </div>
                </div>
                <p>API for getting news in XML format for educational and test projects</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to get news in XML format. Perfect for educational projects, testing and prototyping applications.</p>
                        
                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>
    					
                        <p>If you pass a date in "DD.MM.YYYY" format as a GET parameter to the API, it will return news for that date. Without GET parameters, the API returns today's news.</p>
    					
                    </div>
                    
                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Getting news in XML format</li>
                        <li>Simple HTTP interface</li>
                        <li>XML response format</li>
                        <li>No authentication required</li>
                        <li>Free and without limitations</li>
                        <li>CORS support</li>
                    </ul>
                    
                    <h3>Response Format</h3>
                        <div class="code-example">
                            <pre><code>
&lt;article id="15"&gt;
    &lt;title&gt;Virtual Reality Therapy Cures Phobias&lt;/title&gt;
    &lt;summary&gt;New VR treatment shows 95% success rate in overcoming fears&lt;/summary&gt;
    &lt;content&gt;Clinical trials of virtual reality exposure therapy have demonstrated remarkable success in treating phobias. 
    Patients can gradually confront their fears in controlled digital environments.&lt;/content&gt;
    &lt;author&gt;Dr. Amanda Foster&lt;/author&gt;
    &lt;category&gt;Health&lt;/category&gt;
    &lt;date&gt;15.11.2025&lt;/date&gt;
&lt;/article&gt;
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
                        <span class="info-value">XML</span>
                    </div>
                </div>
                
                <div class="info-card">
                    <h3>Base URL</h3>
                    <p><code>https://mock.prx.by/news/api?date=15.11.2025</code></p>
					<a href="https://mock.prx.by/news/api?date=15.11.2025" class="btn btn-primary">View</a>
                    
                </div>
            </div>
        </div>
    </div>