<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            background: #f5f5f5;
            padding-top: 50px;
        }

        .container {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            width: 600px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.8rem;
            text-align: center;
        }

        .logout {
            text-align: right;
            margin-bottom: 1.5rem;
        }

        .logout button {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            background: #333;
            color: #fff;
            cursor: pointer;
        }

        .logout button:hover {
            background: #555;
        }

        .section {
            margin-bottom: 1.5rem;
        }

        h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        ul, ol {
            padding-left: 1.2rem;
            margin-top: 0.3rem;
        }

        pre {
            background: #f4f4f4;
            padding: 0.8rem;
            border-radius: 6px;
            overflow-x: auto;
        }

        .info {
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="logout">
        <button type="button">Logout</button>
    </div>

    <h1>Welcome</h1>

    <div class="section">
        <p class="info">This page will be protected by authentication in later branches.</p>
    </div>

</div>

</body>
</html>
