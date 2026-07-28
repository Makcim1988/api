<?php
/*<div class="container">
        <!-- API Header -->
        <div class="api-header">
            <div class="api-info">
                <div class="api-title">
                    <div class="api-icon">♏</div>
                    <div>
                        <h1>API для генерации гороскопов</h1>
                    </div>
                </div>
                <p>Простой API для генерации гороскопов для учебных и тестовых проектов</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Документация</h2>
                    <div class="description">
                        <p>Этот API предоставляет простой способ получения гороскопов. Идеально подходит для учебных проектов, тестирования и прототипирования приложений, где требуется применение гороскопов.</p>
                        
                        <p>API не требует аутентификации и полностью бесплатен. Вы можете использовать его в своих проектах без ограничений.</p>
    					<p>Данный API без GET-параметров отдает гороскоп на сегодня для всех знаков зодиака на английском языке.</p>
    					<p>Если в API передать GET-параметр с именем 'zodiac-sign', то API отдаст гороскоп на сегодня для всех знаков зодиака и для определенного в GET-параметре знака на английском языке.</p>
    
    					<pre><code>
$zodiac_sign = [
    'овен' => 'aries',
    'телец' => 'taurus',
    'близнецы' => 'gemini',
    'рак' => 'cancer',
    'лев' => 'leo',
    'дева' => 'virgo',
    'весы' => 'libra',
    'скорпион' => 'scorpio',
    'стрелец' => 'sagittarius',
    'козерог' => 'capricorn',
    'водолей' => 'aquarius',
    'рыбы' => 'pisces'
];
    					</code></pre>
                            <p>Если в API передать GET-параметр с именем 'date', то API отдаст гороскоп на сегодня для всех знаков зодиака и для определенной в GET-параметре даты в формате "дд.мм.гггг".</p>
                            <p>Если в API передать GET-параметры с именами 'date' и 'zodiac-sign', то API отдаст все данные, определенные до этого.</p>
                    </div>
                    
                    <h3>Основные возможности</h3>
                    <ul class="feature-list">
                        <li>Генерация гороскопов на все знаки на сегодня,
			                на все знаки на дату, 
	                        на заданный знак на сегодня,
			                на заданный знак на дату
                        </li>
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
    "today": {
        "aries": "Career achievements and growth. Show leadership qualities at work in the morning. In the afternoon, promising cooperation offers are possible. Personal relationships will require attention. Dedicate the evening to planning future projects.",
        "taurus": "Reliability in the professional sphere strengthens your reputation. In the morning, colleagues trust your opinion on financial matters. At work, financial obligations are met exactly on time. In the afternoon, family responsibilities bring joy and satisfaction. In the evening, enjoy a well-deserved rest with your family.",
        "gemini": "Professional communication is productive and effective. In the morning, business meetings will bring concrete results and profitable agreements. At work, financial contracts will be especially profitable. In the afternoon, presentations of your ideas will be successful. Dedicate the evening to analyzing your achievements.",
        "cancer": "Caring for pets brings peace of mind. In the morning, pets sense your mood and need attention. At work, a photograph of your pet on your desk will create a warm atmosphere. In the afternoon, walking the dog or playing with the cat will relieve tension. In the evening, caring for animals will become a meditative process.",
        "leo": "Professional achievements open up new perspectives. In the morning, career growth becomes obvious and irreversible. At work, complex tasks are solved with royal ease. In the afternoon, offers for international cooperation are possible. Dedicate the evening to planning your career development.",
        "virgo": "Healthy habits strengthen the body and prolong life. In the morning, start implementing a new healthy habit into your life. At work, regular rest breaks will increase productivity. In the afternoon, consultations on healthy living are possible. Dedicate the evening to creating a system of healthy habits.",
        "libra": "Professional partnership brings mutual benefit. In the morning, analyze the effectiveness of current business alliances. At work, joint projects with partners will be especially successful. In the afternoon, offers for new promising partnerships are possible. Dedicate the evening to strengthening business connections.",
        "scorpio": "Professional secrets require wisdom and caution. In the morning, confidential information may be entrusted to you. At work, access to secret data will require responsibility. In the afternoon, offers related to working with classified information are possible. Dedicate the evening to studying the art of keeping secrets.",
        "sagittarius": "Professional development opens new horizons. In the morning, plan your career growth considering international prospects. At work, acquiring new professional skills will increase your value. In the afternoon, offers for promotion or job change are possible. Dedicate the evening to analyzing career opportunities on the global market.",
        "capricorn": "Communication in the business sphere requires seriousness. In the morning, prepare for important business negotiations and meetings. At work, professional communication will strengthen business connections. In the afternoon, productive meetings with influential people are possible. Dedicate the evening to honing business communication skills.",
        "aquarius": "Professional innovations increase competitiveness. In the morning, implement innovative methods into your work. At work, modern approaches to problem-solving will impress management. In the afternoon, offers to implement your innovations are possible. Dedicate the evening to developing innovative work methodologies.",
        "pisces": "Professional creativity becomes a source of income. In the morning, monetize your creative abilities. At work, artistic skills can bring additional earnings. In the afternoon, offers to sell creative works are possible. Dedicate the evening to planning a creative business."
    },
    "today for pisces": "Professional creativity becomes a source of income. In the morning, monetize your creative abilities. At work, artistic skills can bring additional earnings. In the afternoon, offers to sell creative works are possible. Dedicate the evening to planning a creative business.",
    "as of date 25.10.2025": {
        "aries": "Intellectual development continues. Studying something new in the morning will bring practical benefits. Business proposals at work will be promising. In the afternoon, educational events will broaden your horizons. Dedicate the evening to self-education.",
        "taurus": "Gradual learning and growth develop personality. In the morning, new knowledge is absorbed slowly but thoroughly. At work, financial education brings practical benefits. In the afternoon, family traditions are important for preserving the connection between generations. Dedicate the evening to studying your family or lineage history.",
        "gemini": "Learning through communication brings new knowledge. In the morning, new ideas in conversations with educated people will enrich your horizons. In the afternoon, financial education continues through practical experience. Educational meetings and seminars are especially useful today. In the evening, engage in studying new information.",
        "cancer": "Learning family values enriches you spiritually. In the morning, pass on traditions and knowledge to the younger generation. At work, apply family wisdom in your professional activities. In the afternoon, study your family history or compile a family tree. Dedicate the evening to conversations with older relatives.",
        "leo": "Learning through creativity brings special pleasure. In the morning, developing talents opens new horizons. At work, creative skills find practical application. In the afternoon, successes in studying the arts are possible. Dedicate the evening to mastering a new form of creativity.",
        "virgo": "A healthy lifestyle becomes an integral habit. In the morning, assess your progress in maintaining a healthy lifestyle. At work, applying healthy lifestyle principles will increase work capacity. In the afternoon, new discoveries in the field of healthy nutrition are possible. Dedicate the evening to planning further lifestyle improvements.",
        "libra": "Learning the art of communication perfects personality. In the morning, read literature on communication psychology and etiquette. At work, applying diplomatic skills will strengthen your position. In the afternoon, master classes in public speaking are possible. Dedicate the evening to honing communication skills.",
        "scorpio": "Learning through investigation gives profound knowledge. In the morning, study the mysteries of the universe or human nature. At work, an investigative approach to problem-solving will yield results. In the afternoon, discoveries in the field of professional knowledge are possible. Dedicate the evening to searching for hidden patterns.",
        "sagittarius": "Learning through travel provides invaluable experience. In the morning, plan educational trips to other countries or regions. At work, applying knowledge gained from travels will improve results. In the afternoon, offers to participate in educational tours are possible. Dedicate the evening to systematizing knowledge gained from your wanderings.",
        "capricorn": "Learning management becomes the key to success. In the morning, study the principles of effective management and leadership. At work, management skills help coordinate the team's work. In the afternoon, offers for promotion are possible. Dedicate the evening to developing leadership qualities.",
        "aquarius": "Learning programming opens limitless possibilities. In the morning, study programming languages and algorithms. At work, coding skills increase your professional value. In the afternoon, successes in mastering complex programming concepts are possible. Dedicate the evening to creating your own software products.",
        "pisces": "Learning art develops sensitivity. In the morning, study with professional artists or musicians. At work, artistic education improves perception. In the afternoon, masterclasses with renowned masters are possible. Dedicate the evening to perfecting your artistic skills."
    },
    "as of date 25.10.2025 for pisces": "Learning art develops sensitivity. In the morning, study with professional artists or musicians. At work, artistic education improves perception. In the afternoon, masterclasses with renowned masters are possible. Dedicate the evening to perfecting your artistic skills."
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
                    <p><code>https://mock.prx.by/horoscope/api?zodiac-sign=sagittarius&date=25.10.2025</code></p>
					<a href="https://mock.prx.by/horoscope/api?zodiac-sign=sagittarius&date=25.10.2025" class="btn btn-primary">Просмотреть</a>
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
                    <div class="api-icon">♏</div>
                    <div>
                        <h1>API for Generating Horoscopes</h1>
                    </div>
                </div>
                <p>Simple API for generating horoscopes for educational and test projects</p>
            </div>
        </div>

        <!-- API Details -->
        <div class="api-details">
            <div class="main-content">
                <section id="docs">
                    <h2 class="section-title">Documentation</h2>
                    <div class="description">
                        <p>This API provides a simple way to get horoscopes. Perfect for educational projects, testing and prototyping applications where horoscopes are required.</p>
                        
                        <p>The API does not require authentication and is completely free. You can use it in your projects without restrictions.</p>
    					<p>This API without GET parameters returns today's horoscope for all zodiac signs in English.</p>
    					<p>If you pass a GET parameter named 'zodiac-sign' to the API, it will return today's horoscope for all zodiac signs and for the specific sign specified in the GET parameter in English.</p>
    
    					<pre><code>
$zodiac_sign = [
    'aries' => 'aries',
    'taurus' => 'taurus',
    'gemini' => 'gemini',
    'cancer' => 'cancer',
    'leo' => 'leo',
    'virgo' => 'virgo',
    'libra' => 'libra',
    'scorpio' => 'scorpio',
    'sagittarius' => 'sagittarius',
    'capricorn' => 'capricorn',
    'aquarius' => 'aquarius',
    'pisces' => 'pisces'
];
    					</code></pre>
                            <p>If you pass a GET parameter named 'date' to the API, it will return the horoscope for all zodiac signs and for the specific date specified in the GET parameter in "dd.mm.yyyy" format.</p>
                            <p>If you pass GET parameters named 'date' and 'zodiac-sign' to the API, it will return all data defined previously.</p>
                    </div>
                    
                    <h3>Main Features</h3>
                    <ul class="feature-list">
                        <li>Generating horoscopes for all signs for today,
			                for all signs for a date, 
	                        for a specified sign for today,
			                for a specified sign for a date
                        </li>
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
    "today": {
        "aries": "Career achievements and growth. Show leadership qualities at work in the morning. In the afternoon, promising cooperation offers are possible. Personal relationships will require attention. Dedicate the evening to planning future projects.",
        "taurus": "Reliability in the professional sphere strengthens your reputation. In the morning, colleagues trust your opinion on financial matters. At work, financial obligations are met exactly on time. In the afternoon, family responsibilities bring joy and satisfaction. In the evening, enjoy a well-deserved rest with your family.",
        "gemini": "Professional communication is productive and effective. In the morning, business meetings will bring concrete results and profitable agreements. At work, financial contracts will be especially profitable. In the afternoon, presentations of your ideas will be successful. Dedicate the evening to analyzing your achievements.",
        "cancer": "Caring for pets brings peace of mind. In the morning, pets sense your mood and need attention. At work, a photograph of your pet on your desk will create a warm atmosphere. In the afternoon, walking the dog or playing with the cat will relieve tension. In the evening, caring for animals will become a meditative process.",
        "leo": "Professional achievements open up new perspectives. In the morning, career growth becomes obvious and irreversible. At work, complex tasks are solved with royal ease. In the afternoon, offers for international cooperation are possible. Dedicate the evening to planning your career development.",
        "virgo": "Healthy habits strengthen the body and prolong life. In the morning, start implementing a new healthy habit into your life. At work, regular rest breaks will increase productivity. In the afternoon, consultations on healthy living are possible. Dedicate the evening to creating a system of healthy habits.",
        "libra": "Professional partnership brings mutual benefit. In the morning, analyze the effectiveness of current business alliances. At work, joint projects with partners will be especially successful. In the afternoon, offers for new promising partnerships are possible. Dedicate the evening to strengthening business connections.",
        "scorpio": "Professional secrets require wisdom and caution. In the morning, confidential information may be entrusted to you. At work, access to secret data will require responsibility. In the afternoon, offers related to working with classified information are possible. Dedicate the evening to studying the art of keeping secrets.",
        "sagittarius": "Professional development opens new horizons. In the morning, plan your career growth considering international prospects. At work, acquiring new professional skills will increase your value. In the afternoon, offers for promotion or job change are possible. Dedicate the evening to analyzing career opportunities on the global market.",
        "capricorn": "Communication in the business sphere requires seriousness. In the morning, prepare for important business negotiations and meetings. At work, professional communication will strengthen business connections. In the afternoon, productive meetings with influential people are possible. Dedicate the evening to honing business communication skills.",
        "aquarius": "Professional innovations increase competitiveness. In the morning, implement innovative methods into your work. At work, modern approaches to problem-solving will impress management. In the afternoon, offers to implement your innovations are possible. Dedicate the evening to developing innovative work methodologies.",
        "pisces": "Professional creativity becomes a source of income. In the morning, monetize your creative abilities. At work, artistic skills can bring additional earnings. In the afternoon, offers to sell creative works are possible. Dedicate the evening to planning a creative business."
    },
    "today for pisces": "Professional creativity becomes a source of income. In the morning, monetize your creative abilities. At work, artistic skills can bring additional earnings. In the afternoon, offers to sell creative works are possible. Dedicate the evening to planning a creative business.",
    "as of date 25.10.2025": {
        "aries": "Intellectual development continues. Studying something new in the morning will bring practical benefits. Business proposals at work will be promising. In the afternoon, educational events will broaden your horizons. Dedicate the evening to self-education.",
        "taurus": "Gradual learning and growth develop personality. In the morning, new knowledge is absorbed slowly but thoroughly. At work, financial education brings practical benefits. In the afternoon, family traditions are important for preserving the connection between generations. Dedicate the evening to studying your family or lineage history.",
        "gemini": "Learning through communication brings new knowledge. In the morning, new ideas in conversations with educated people will enrich your horizons. In the afternoon, financial education continues through practical experience. Educational meetings and seminars are especially useful today. In the evening, engage in studying new information.",
        "cancer": "Learning family values enriches you spiritually. In the morning, pass on traditions and knowledge to the younger generation. At work, apply family wisdom in your professional activities. In the afternoon, study your family history or compile a family tree. Dedicate the evening to conversations with older relatives.",
        "leo": "Learning through creativity brings special pleasure. In the morning, developing talents opens new horizons. At work, creative skills find practical application. In the afternoon, successes in studying the arts are possible. Dedicate the evening to mastering a new form of creativity.",
        "virgo": "A healthy lifestyle becomes an integral habit. In the morning, assess your progress in maintaining a healthy lifestyle. At work, applying healthy lifestyle principles will increase work capacity. In the afternoon, new discoveries in the field of healthy nutrition are possible. Dedicate the evening to planning further lifestyle improvements.",
        "libra": "Learning the art of communication perfects personality. In the morning, read literature on communication psychology and etiquette. At work, applying diplomatic skills will strengthen your position. In the afternoon, master classes in public speaking are possible. Dedicate the evening to honing communication skills.",
        "scorpio": "Learning through investigation gives profound knowledge. In the morning, study the mysteries of the universe or human nature. At work, an investigative approach to problem-solving will yield results. In the afternoon, discoveries in the field of professional knowledge are possible. Dedicate the evening to searching for hidden patterns.",
        "sagittarius": "Learning through travel provides invaluable experience. In the morning, plan educational trips to other countries or regions. At work, applying knowledge gained from travels will improve results. In the afternoon, offers to participate in educational tours are possible. Dedicate the evening to systematizing knowledge gained from your wanderings.",
        "capricorn": "Learning management becomes the key to success. In the morning, study the principles of effective management and leadership. At work, management skills help coordinate the team's work. In the afternoon, offers for promotion are possible. Dedicate the evening to developing leadership qualities.",
        "aquarius": "Learning programming opens limitless possibilities. In the morning, study programming languages and algorithms. At work, coding skills increase your professional value. In the afternoon, successes in mastering complex programming concepts are possible. Dedicate the evening to creating your own software products.",
        "pisces": "Learning art develops sensitivity. In the morning, study with professional artists or musicians. At work, artistic education improves perception. In the afternoon, masterclasses with renowned masters are possible. Dedicate the evening to perfecting your artistic skills."
    },
    "as of date 25.10.2025 for pisces": "Learning art develops sensitivity. In the morning, study with professional artists or musicians. At work, artistic education improves perception. In the afternoon, masterclasses with renowned masters are possible. Dedicate the evening to perfecting your artistic skills."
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
                    <p><code>https://mock.prx.by/horoscope/api?zodiac-sign=sagittarius&date=25.10.2025</code></p>
					<a href="https://mock.prx.by/horoscope/api?zodiac-sign=sagittarius&date=25.10.2025" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
    </div>