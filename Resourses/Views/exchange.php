<?php
/*<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">📈</div>
                    <div>
                        <h1>API для получения курса белорусского рубля</h1>
                    </div>
                </div>
                <p>API для получения курса белорусского рубля для учебных и тестовых проектов</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Документация</h2>
                    <div class="description">
                        <p>Этот API предоставляет простой способ получения курса белорусского рубля. Идеально подходит для учебных проектов, тестирования и прототипирования приложений.</p>
                        
                        <p>API не требует аутентификации и полностью бесплатен. Вы можете использовать его в своих проектах без ограничений.</p>
    					
                        <p>Если в API передать GET-параметром дату в формате "ДД.ММ.ГГГГ", то API отдаст курс белорусского рубля на эту дату. Без GET-параметра API отдает курс белорусского рубля на сегодня</p>
    					
    					<ul class="feature-list">
                            <li>Cur_ID – внутренний код</li>
                            <li>Date – дата, на которую запрашивается курс</li>
                            <li>Cur_Abbreviation – буквенный код</li>
                            <li>Cur_Scale – количество единиц иностранной валюты</li>
                            <li>Cur_Name – наименование валюты на русском языке во множественном, либо в единственном числе, в зависимости от количества единиц</li>
                            <li>Cur_OfficialRate – курс</li>
                        </ul>
                    </div>
                    
                    <h3>Основные возможности</h3>
                    <ul class="feature-list">
                        <li>Получение курса белорусского рубля</li>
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
    "Cur_ID": 440,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "AUD",
    "Cur_Scale": 1,
    "Cur_Name": "Австралийский доллар",
    "Cur_OfficialRate": 1.9388
  },
  {
    "Cur_ID": 510,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "AMD",
    "Cur_Scale": 1000,
    "Cur_Name": "Армянских драмов",
    "Cur_OfficialRate": 7.7695
  },
  {
    "Cur_ID": 441,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "BGN",
    "Cur_Scale": 1,
    "Cur_Name": "Болгарский лев",
    "Cur_OfficialRate": 1.7640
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
                    <p><code>https://mock.prx.by/exchange/api?date=15.11.2025</code></p>
					<a href="https://mock.prx.by/exchange/api?date=15.11.2025" class="btn btn-primary">Просмотреть</a>
                    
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
                    <div class="api-icon">📈</div>
                    <div>
                        <h1>API for Getting Exchange Rates</h1>
                    </div>
                </div>
                <p>API for getting exchange rates for educational and test projects</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to get exchange rates. Perfect for educational projects, testing and prototyping applications.</p>
                        
                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>
    					
                        <p>If you pass a date in "DD.MM.YYYY" format as a GET parameter to the API, it will return exchange rates for that date. Without GET parameters, the API returns exchange rates for today.</p>
    					
    					<ul class="feature-list">
                            <li>Cur_ID – internal code</li>
                            <li>Date – date for which the exchange rate is requested</li>
                            <li>Cur_Abbreviation – alphabetic code</li>
                            <li>Cur_Scale – number of foreign currency units</li>
                            <li>Cur_Name – currency name in English</li>
                            <li>Cur_OfficialRate – exchange rate</li>
                        </ul>
                    </div>
                    
                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Getting exchange rates for popular currencies</li>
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
    "Cur_ID": 145,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "USD",
    "Cur_Scale": 1,
    "Cur_Name": "US Dollar",
    "Cur_OfficialRate": 2.5012
  },
  {
    "Cur_ID": 292,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "EUR",
    "Cur_Scale": 1,
    "Cur_Name": "Euro",
    "Cur_OfficialRate": 2.6987
  },
  {
    "Cur_ID": 298,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "RUB",
    "Cur_Scale": 100,
    "Cur_Name": "Russian Ruble",
    "Cur_OfficialRate": 3.2156
  },
  {
    "Cur_ID": 293,
    "Date": "2025-11-18T00:00:00",
    "Cur_Abbreviation": "GBP",
    "Cur_Scale": 1,
    "Cur_Name": "British Pound",
    "Cur_OfficialRate": 3.1023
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
                    <p><code>https://mock.prx.by/exchange/api?date=15.11.2025</code></p>
					<a href="https://mock.prx.by/exchange/api?date=15.11.2025" class="btn btn-primary">View</a>
                    
                </div>
            </div>
        </div>
    </div>