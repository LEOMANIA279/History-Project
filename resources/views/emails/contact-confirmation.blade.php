<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Xác nhận tiếp nhận thông tin</title>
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
        
        <h2>Xin chào {{ $userName }}!</h2>
        
        <p>Cảm ơn bạn đã liên hệ với chúng tôi.</p>
        
        <p><strong>Chúng tôi đã nhận được tin nhắn của bạn:</strong></p>
        
        <div class="message-box">
            <strong>📝 Nội dung:</strong><br>
            {{ $userMessage }}
        </div>
        
        <p><strong>📧 Email của bạn:</strong> {{ $userEmail }}</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <div class="btn">✅ Đã tiếp nhận thông tin</div>
        </div>
        
        <p>Chúng tôi sẽ phản hồi lại bạn trong thời gian sớm nhất (thường trong vòng 24-48 giờ làm việc).</p>
        
        <p>Trân trọng,<br>
        <strong>Đội ngũ History Project</strong></p>
        
        <div class="footer">
            <p>Email này được gửi tự động từ hệ thống, vui lòng không phản hồi lại email này.</p>
            <p>&copy; 2024 History Project. Tất cả các quyền được bảo lưu.</p>
        </div>
    </div>
</body>
</html>
