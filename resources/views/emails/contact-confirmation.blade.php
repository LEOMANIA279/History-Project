<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Информация подтверждена и принята</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
            margin: -30px -30px 20px -30px;
        }
        h2 {
            color: #2c3e50;
        }
        .message-box {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #7f8c8d;
            font-size: 12px;
        }
        .btn {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 History Project</h1>
        </div>
        
        <h2>Здравствуйте, {{ $userName }}!</h2>
        
        <p>Спасибо, что связались с нами.</p>
        
        <p><strong>Мы получили ваше сообщение:</strong></p>
        
        <div class="message-box">
            <strong>📝 Содержание:</strong><br>
            {{ $userMessage }}
        </div>
        
        <p><strong>📧 Ваш email:</strong> {{ $userEmail }}</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <div class="btn">✅ Информация принята</div>
        </div>
        
        <p>Мы ответим вам в ближайшее время (обычно в течение 24–48 рабочих часов).</p>
        
        <p>С уважением,<br>
        <strong>Команда History Project</strong></p>
        
        <div class="footer">
            <p>Это письмо сгенерировано автоматически, пожалуйста, не отвечайте на него.</p>
            <p>&copy; 2024 History Project. Все права защищены.</p>
        </div>
    </div>
</body>
</html>
