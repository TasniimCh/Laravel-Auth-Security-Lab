<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Session-Based Auth Lab</title>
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

        h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .section {
            margin-bottom: 1.5rem;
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

    <!-- LOGOUT BUTTON AT THE TOP -->
    <div class="logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <h1>Welcome, {{ Auth::user()->name }}</h1>

    <div class="section">
        <p>This page demonstrates <strong>session-based authentication</strong> in Laravel.</p>

        <h3>Concept Overview</h3>
        <ol>
            <li>User logs in with email + password</li>
            <li>Server creates a session</li>
            <li>Server gives the browser a session ID</li>
            <li>Browser sends that session ID on every request (via cookie)</li>
            <li>Server uses the session ID to retrieve user identity</li>
        </ol>
    </div>

    <div class="section">
        <h3>Session Storage Options</h3>
        <ul>
            <li><strong>Array:</strong> Fast and good for testing (data lost on each request)</li>
            <li><strong>File:</strong> Default Laravel option, simple, local-only, good for small apps</li>
            <li><strong>Database:</strong> Centralized, inspectable, supports multiple servers (used here)</li>
            <li><strong>Redis/Memcached/DynamoDB:</strong> Scalable used for production-scale apps</li>
        </ul>
    </div>

    <div class="section">
        <h3>Session Lifecycle </h3>
        <ul>
            <li>Session row is created after successful login</li>
            <li>Session cookie is sent to the browser</li>
            <li>Session is invalidated on logout</li>
            <li>Optional: Expired sessions are cleaned lazily or via scheduler</li>
        </ul>
    </div>

    <div class="section">
        <h3>Implementation Steps</h3>
        <ul>
            <li>Configure <code>auth.php</code> to use the <code>web</code> guard and <code>User</code> provider</li>
            <li>Configure <code>session.php</code> to store sessions in database, set cookie name, expiration, HttpOnly, SameSite</li>
            <li>Create <code>AuthController</code> with login/logout logic</li>
            <li>Protect routes with <code>auth</code> middleware</li>
            <li>Optionally clean expired sessions using <code>expire_on_close</code> or scheduled prune jobs</li>
            <li>Validate inputs and handle errors</li>
        </ul>
    </div>

</div>

</body>
</html>
