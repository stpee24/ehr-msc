<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient One Time Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        }


        .logo {
            /* text-align: center; */
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 150px;
        }

        h1 {
            color: #333333;
            font-size: 24px;
            margin-top: 0;
        }

        p {
            color: #555555;
            font-size: 16px;
            line-height: 1.5;
        }


        .code {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
        <h3>MEDISTORE</h3>
        </div>
        <p>Dear {{ $user->name }},</p>
        <p>A request has been made by {{$practitioner->name}}, A Health Practitioner with {{$practitioner->care_provider}}</p>
        <p>Please provide the Practitioner with the One Time Code below.</p>
        <div class="code">{{$groupcode}}</div>
        <p>&nbsp;</p>
        <p>Thank you,<br>MediStore</p>
    </div>
</body>

</html>