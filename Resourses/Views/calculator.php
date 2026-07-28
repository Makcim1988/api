<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">🧮</div>
                    <div>
                        <h1>Calculator API</h1>
                    </div>
                </div>
                <p>Simple API for performing basic arithmetic operations (addition, subtraction, multiplication, division) for educational and test projects.</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to perform basic arithmetic operations such as addition, subtraction, multiplication and division. Perfect for educational projects, testing and prototyping applications where calculation functionality is required.</p>

                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>

                        <p>To use the API, send a <strong>POST request</strong> with JSON data containing the following keys:</p>
                        <ul>
                            <li><code>a</code> — first number</li>
                            <li><code>b</code> — second number</li>
                            <li><code>operation</code> — operation symbol (<code>+</code>, <code>-</code>, <code>*</code>, <code>/</code>)</li>
                        </ul>

                        <p>Example request body:</p>
                        <div class="code-example">
                            <pre><code>
{
    "a": 5,
    "b": 3,
    "operation": "+"
}
                            </code></pre>
                        </div>
                    </div>


                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Performing basic arithmetic operations: addition, subtraction, multiplication, division</li>
                        <li>Simple HTTP interface</li>
                        <li>JSON request and response format</li>
                        <li>No authentication required</li>
                        <li>Free and without limitations</li>
                        <li>CORS support</li>
                    </ul>

                    <h3>Response Format</h3>
                    <div class="code-example">
                        <pre><code>
{
    "a": 5,
    "b": 3,
    "operation": "+",
    "result": 8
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
                    <p><code>https://mock.prx.by/Storage/Api/calculator.php</code></p>
					<a href="https://mock.prx.by/Storage/Api/calculator.php" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
    </div>