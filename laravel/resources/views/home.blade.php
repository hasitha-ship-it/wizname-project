<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WizName - Find Your Perfect Domain</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            width: 100%;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
            font-size: 48px;
            font-weight: 700;
            color: white;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .logo-accent {
            color: #ffa41f;
        }

        .tagline {
            text-align: center;
            color: rgba(255,255,255,0.9);
            font-size: 20px;
            margin-bottom: 50px;
        }

        .search-card {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .search-title {
            font-size: 24px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
            text-align: center;
        }

        .search-subtitle {
            color: #718096;
            text-align: center;
            margin-bottom: 30px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .search-input {
            flex: 1;
            padding: 18px 24px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        .search-input:focus {
            border-color: #ffa41f;
            box-shadow: 0 0 0 3px rgba(255, 164, 31, 0.1);
        }

        .search-btn {
            padding: 18px 40px;
            background: #ffa41f;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(255, 164, 31, 0.4);
        }

        .search-btn:hover {
            background: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 164, 31, 0.5);
        }

        .search-examples {
            text-align: center;
            color: #a0aec0;
            font-size: 14px;
        }

        .search-examples span {
            color: #667eea;
            cursor: pointer;
            margin: 0 8px;
            transition: color 0.2s;
        }

        .search-examples span:hover {
            color: #ffa41f;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
        }

        .feature {
            text-align: center;
            padding: 20px;
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .feature-title {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .feature-desc {
            color: #718096;
            font-size: 14px;
        }

        .login-links {
            position: absolute;
            top: 30px;
            right: 30px;
            display: flex;
            gap: 15px;
        }

        .login-link {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
        }

        .login-link:hover {
            background: rgba(255,255,255,0.2);
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .logo {
                font-size: 36px;
            }

            .search-card {
                padding: 30px 20px;
            }

            .login-links {
                position: static;
                justify-content: center;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    @if (Route::has('login'))
        <div class="login-links">
            @auth
                <a href="{{ url('/dashboard') }}" class="login-link">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="login-link">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="login-link">Register</a>
                @endif
            @endauth
        </div>
    @endif

    <div class="container">
        <div class="logo">
            Wiz<span class="logo-accent">Name</span>
        </div>
        <div class="tagline">
            Find, Check, and Register Your Perfect Domain Name
        </div>

        <div class="search-card">
            <h1 class="search-title">What's your dream domain?</h1>
            <p class="search-subtitle">Search from over 1,400+ domain extensions</p>

            <form action="{{ route('domain.check') }}" method="GET" class="search-form">
                <input 
                    type="text" 
                    name="domain_name" 
                    class="search-input" 
                    placeholder="Enter your domain (e.g., buildfast.io)"
                    required
                    autofocus
                >
                <button type="submit" class="search-btn">
                    Search Domain
                </button>
            </form>

            <div class="search-examples">
                Try: 
                <span onclick="document.querySelector('.search-input').value='techstartup'">techstartup</span>
                <span onclick="document.querySelector('.search-input').value='myshop'">myshop</span>
                <span onclick="document.querySelector('.search-input').value='buildfast'">buildfast</span>
            </div>

            <div class="features">
                <div class="feature">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div class="feature-title">Instant Check</div>
                    <div class="feature-desc">Real-time availability</div>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>  
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="feature-title">1,400+ TLDs</div>
                    <div class="feature-desc">All extensions available</div>
                </div>

                <div class="feature">
                    <div class="feature-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"></path>
                            <path d="M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>
                        </svg>
                    </div>
                    <div class="feature-title">Best Prices</div>
                    <div class="feature-desc">Competitive pricing</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
