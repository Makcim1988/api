<?php
/*    <div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">🛒</div>
                    <div>
                        <h1>API для генерации списка покупок</h1>
                    </div>
                </div>
                <p>Простой API для генерации списка покупок для учебных и тестовых проектов</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Документация</h2>
                    <div class="description">
                        <p>Этот API предоставляет простой способ получения списка покупок. Идеально подходит для учебных проектов, тестирования и прототипирования приложений, где требуется применение списка покупок.</p>
                        
                        <p>API не требует аутентификации и полностью бесплатен. Вы можете использовать его в своих проектах без ограничений.</p>
    					
                        <p>Если в API передать GET-параметр с именем '?purchases=all', то API отдаст все покупки, находящиеся в базе данных. При введенном GET-параметре '?date=YYYY-MM-DD' API отдаст список покупок на заданную дату и общую сумму покупок. GET-параметры '?date1=YYYY-MM-DD&date2=YYYY-MM-DD' позволят API отдать список покупок в просмежутке от 'date1' до 'date2'</p>
                    </div>
                    
                    <h3>Основные возможности</h3>
                    <ul class="feature-list">
                        <li>Генерация списка покупок</li>
                        <li>Простой HTTP-интерфейс</li>
                        <li>Ответ в формате JSON</li>
                        <li>Не требует аутентификации</li>
                        <li>Бесплатно и без ограничений</li>
                        <li>Поддержка CORS</li>
                    </ul>
                    
                    <h3>Формат ответа</h3>
                        <div class="code-example">
                            <pre><code>
{"purchases":
[{"id":"1","item_name":"Хлеб","amount":"1.20","purchased_at":"2025-11-01"},{"id":"2","item_name":"Молоко","amount":"2.50","purchased_at":"2025-11-01"},{"id":"3","item_name":"Сыр","amount":"4.80","purchased_at":"2025-11-01"},{"id":"4","item_name":"Яблоки","amount":"3.10","purchased_at":"2025-11-01"},{"id":"5","item_name":"Мясо","amount":"7.90","purchased_at":"2025-11-01"},{"id":"6","item_name":"Кофе","amount":"5.50","purchased_at":"2025-11-02"},{"id":"7","item_name":"Чай","amount":"2.30","purchased_at":"2025-11-02"}, ...}]
}

{"Покупки на 2025-11-01":
[{"item_name":"Хлеб","amount":"1.20"},{"item_name":"Молоко","amount":"2.50"},{"item_name":"Сыр","amount":"4.80"},{"item_name":"Яблоки","amount":"3.10"},{"item_name":"Мясо","amount":"7.90"}]
}

{"Сумма покупок на 2025-11-01":"19.50"}

{"Покупки на 2025-11-01":
[{"item_name":"Хлеб","amount":"1.20"},{"item_name":"Молоко","amount":"2.50"},{"item_name":"Сыр","amount":"4.80"},{"item_name":"Яблоки","amount":"3.10"},{"item_name":"Мясо","amount":"7.90"},{"item_name":"Кофе","amount":"5.50"},{"item_name":"Чай","amount":"2.30"},{"item_name":"Шоколад","amount":"3.75"},{"item_name":"Мука","amount":"1.80"},{"item_name":"Рис","amount":"2.10"},{"item_name":"Сахар","amount":"2.60"},{"item_name":"Соль","amount":"0.90"},{"item_name":"Масло","amount":"3.40"},{"item_name":"Курица","amount":"6.80"},{"item_name":"Печенье","amount":"2.20"},{"item_name":"Йогурт","amount":"1.50"},{"item_name":"Кефир","amount":"1.70"},{"item_name":"Бананы","amount":"2.90"},{"item_name":"Апельсины","amount":"3.30"},{"item_name":"Груши","amount":"3.00"}]
}

{"Сумма покупок c 2025-11-01 по 2025-11-04":"63.25"}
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
                    <p><code>https://mock.prx.by/purchases/api?purchases=all&date=2025-11-01&date1=2025-11-01&date2=2025-11-04</code></p>
					<a href="https://mock.prx.by/purchases/api?purchases=all&date=2025-11-01&date1=2025-11-01&date2=2025-11-04" class="btn btn-primary">Просмотреть</a>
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
                    <div class="api-icon">🛒</div>
                    <div>
                        <h1>API for Generating Shopping List</h1>
                    </div>
                </div>
                <p>Simple API for generating shopping lists for educational and test projects</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to get shopping lists. Perfect for educational projects, testing and prototyping applications where shopping list functionality is required.</p>
                        
                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>
    					
                        <p>If you pass the GET parameter '?purchases=all' to the API, it will return all purchases in the database. With the GET parameter '?date=YYYY-MM-DD', the API will return the shopping list for the specified date and the total purchase amount. GET parameters '?date1=YYYY-MM-DD&date2=YYYY-MM-DD' will allow the API to return the shopping list in the range from 'date1' to 'date2'.</p>
                    </div>
                    
                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Generating shopping lists</li>
                        <li>Simple HTTP interface</li>
                        <li>JSON response format</li>
                        <li>No authentication required</li>
                        <li>Free and without limitations</li>
                        <li>CORS support</li>
                    </ul>
                    
                    <h3>Response Format</h3>
                        <div class="code-example">
                            <pre><code>
{"purchases":
[{"id":"1","item_name":"Bread","amount":"1.20","purchased_at":"2025-11-01"},{"id":"2","item_name":"Milk","amount":"2.50","purchased_at":"2025-11-01"},{"id":"3","item_name":"Cheese","amount":"4.80","purchased_at":"2025-11-01"},{"id":"4","item_name":"Apples","amount":"3.10","purchased_at":"2025-11-01"},{"id":"5","item_name":"Meat","amount":"7.90","purchased_at":"2025-11-01"},{"id":"6","item_name":"Coffee","amount":"5.50","purchased_at":"2025-11-02"},{"id":"7","item_name":"Tea","amount":"2.30","purchased_at":"2025-11-02"}, ...}]
}

{"Purchases for 2025-11-01":
[{"item_name":"Bread","amount":"1.20"},{"item_name":"Milk","amount":"2.50"},{"item_name":"Cheese","amount":"4.80"},{"item_name":"Apples","amount":"3.10"},{"item_name":"Meat","amount":"7.90"}]
}

{"Total purchases for 2025-11-01":"19.50"}

{"Purchases for 2025-11-01":
[{"item_name":"Bread","amount":"1.20"},{"item_name":"Milk","amount":"2.50"},{"item_name":"Cheese","amount":"4.80"},{"item_name":"Apples","amount":"3.10"},{"item_name":"Meat","amount":"7.90"},{"item_name":"Coffee","amount":"5.50"},{"item_name":"Tea","amount":"2.30"},{"item_name":"Chocolate","amount":"3.75"},{"item_name":"Flour","amount":"1.80"},{"item_name":"Rice","amount":"2.10"},{"item_name":"Sugar","amount":"2.60"},{"item_name":"Salt","amount":"0.90"},{"item_name":"Butter","amount":"3.40"},{"item_name":"Chicken","amount":"6.80"},{"item_name":"Cookies","amount":"2.20"},{"item_name":"Yogurt","amount":"1.50"},{"item_name":"Kefir","amount":"1.70"},{"item_name":"Bananas","amount":"2.90"},{"item_name":"Oranges","amount":"3.30"},{"item_name":"Pears","amount":"3.00"}]
}

{"Total purchases from 2025-11-01 to 2025-11-04":"63.25"}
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
                    <p><code>https://mock.prx.by/purchases/api?purchases=all&date=2025-11-01&date1=2025-11-01&date2=2025-11-04</code></p>
					<a href="https://mock.prx.by/purchases/api?purchases=all&date=2025-11-01&date1=2025-11-01&date2=2025-11-04" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
    </div>