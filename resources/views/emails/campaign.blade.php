<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {font-family: Arial, sans-serif; line-height: 1.6; color: #333;}
        .container {width: 80%; margin: 20px auto; padding: 20px; border: 
                    1px solid #ddd; border-radius: 8px;}
        .button {display: inline-block; padding: 10px 20px; background-color: #007bff;
            color: #ffffff !important; text-decoration: none; border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            {!! nl2br(e($campaign->email_body)) !!}
        </div>

        <a href="{{ $campaign->phishing_link }}" class="button">
            Click Here to Proceed
        </a>
    </div>
</body>
</html>