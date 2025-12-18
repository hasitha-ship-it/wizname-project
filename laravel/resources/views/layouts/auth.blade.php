<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

   
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Welcome')</title>

   
    <meta name="description" content="Sign in to your account or create a new account to get started.">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Inline styles for auth pages -->
    <style>
        /* Authentication Pages Custom Styles */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #ffffff;
            overflow-x: hidden;
        }

        /* 
           Two Column Layout
           */

        .auth-container {
            display: grid;
            grid-template-columns: 50% 50%;
            min-height: 100vh;
            width: 100%;
        }

        

        .auth-brand-section {
            background: linear-gradient(135deg, #003155 0%, #004a7c 50%, #005a94 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 80px;
            position: relative;
            overflow: hidden;
        }

        .auth-brand-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/images/brand-illustration.png') center/contain no-repeat;
            opacity: 0.15;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #ffffff;
            max-width: 500px;
          
        }
        #reg-brand-content {
            top: -365px;
            .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #ffffff;
            max-width: 500px;
          
        }
        }

        .brand-logo {
            width: 180px;
            height: 65px;
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .brand-illustration {
            margin: 40px 0;
            animation: fadeInUp 1s ease-out;
        }

        .brand-illustration img {
            max-width: 400px;
            width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.2));
        }

        .brand-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .brand-description {
            font-size: 18px;
            line-height: 1.6;
            opacity: 0.95;
            margin-bottom: 40px;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        .brand-features {
            list-style: none;
            text-align: left;
            margin: 0 auto;
            max-width: 400px;
        }

        .brand-features li {
            padding: 12px 0;
            padding-left: 30px;
            position: relative;
            font-size: 16px;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .brand-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #ffffff;
            font-weight: 700;
            font-size: 18px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

      

        .auth-form-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            background: #f8f9fa;
        }

        .auth-card {
            background: transparent;
            border-radius: 24px;
            /* box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08); */
            padding: 50px 45px;
            width: 100%;
            max-width: 725px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .auth-card-logo {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .auth-card-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            text-align: center;
            margin-bottom: 12px;
        }

        .auth-card-subtitle {
            font-size: 15px;
            color: #6b7280;
            text-align: center;
            margin-bottom: 32px;
        }

        /* Tab Navigation */
        .auth-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 32px;
            background: #f3f4f6;
            padding: 6px;
            border-radius: 12px;
        }

        .auth-tab {
            flex: 1;
            padding: 10px 20px;
            border: none;
            background: transparent;
            color: #6b7280;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .auth-tab:hover {
            color: #1a1a1a;
        }

        .auth-tab.active {
            background: #ffffff;
            color: #1a1a1a;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        /* Form Styles */
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
           
        }

        .form-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .form-input-icon {
            position: absolute;
            left: 16px;
            color: #1a1a1a;
            font-size: 16px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px 14px 46px;
            border: 1px solid #918f8f;
            border-radius: 12px;
            font-size: 15px;
            color: #1a1a1a;
            background: transparent;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus {
            outline: none;
            border-color: #ffa41f;
            /* box-shadow: 0 0 0 4px rgba(255, 164, 31, 0.1); */
        }

        .form-input.is-invalid {
            border-color: #ef4444;
        }

        .form-input.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 13px;
            margin-top: 6px;
            display: block;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 16px;
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 18px;
            padding: 4px;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #6b7280;
        }

        /* Form Row */
        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin: 8px 0;
        }

        .form-checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-checkbox {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            border: 2px solid #d1d5db;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .form-checkbox:checked {
            background: #ffa41f;
            border-color: #ffa41f;
        }

        .form-checkbox-label {
            font-size: 14px;
            color: #4b5563;
            cursor: pointer;
            user-select: none;
        }

        .form-link {
            font-size: 14px;
            color: #ffa41f;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .form-link:hover {
            color: #cc8319;
            text-decoration: underline;
        }

        /* Submit Button */
        .auth-submit-btn {
            width: 100%;
            padding: 15px 24px;
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
        }

        .auth-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 164, 31, 0.4);
        }

        .auth-submit-btn:active {
            transform: translateY(0);
        }

        /* Footer */
        .auth-footer {
            margin-top: 32px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
        }

        .auth-footer a {
            color: #ffa41f;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        /* ===================================
           Responsive Design
           =================================== */

        @media (max-width: 1024px) {
            .auth-container {
                grid-template-columns: 50% 50%;
            }

            .auth-brand-section {
                padding: 40px 50px;
            }

            .brand-title {
                font-size: 36px;
            }

            .brand-illustration img {
                max-width: 300px;
            }
        }

        @media (max-width: 768px) {
            .auth-container {
                grid-template-columns: 1fr;
            }

            .auth-brand-section {
                min-height: 40vh;
                padding: 40px 30px;
            }

            .brand-logo {
                width: 60px;
                height: 60px;
                font-size: 28px;
                margin-bottom: 20px;
            }

            .brand-illustration {
                display: none;
            }

            .brand-title {
                font-size: 28px;
                margin-bottom: 12px;
            }

            .brand-description {
                font-size: 16px;
                margin-bottom: 20px;
            }

            .brand-features {
                display: none;
            }

            .auth-form-section {
                padding: 40px 20px;
            }

            .auth-card {
                padding: 40px 30px;
                border-radius: 20px;
            }

            .auth-card-title {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 30px 24px;
            }

            .form-input {
                padding: 12px 14px 12px 42px;
                font-size: 14px;
            }

            .auth-submit-btn {
                padding: 13px 20px;
                font-size: 15px;
            }
        }

        /* ===================================
           Form Sections & Two Column Layout
           =================================== */

        .form-section {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #ffa41f;
            display: inline-block;
        }

        .form-grid-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-grid-full {
            grid-column: 1 / -1;
        }

        @media (max-width: 768px) {
            .form-grid-2col {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .form-grid-full {
                grid-column: auto;
            }
        }

        /* Country Code Dropdown */
        .phone-input-group {
            display: flex;
            gap: 8px;
        }

        .country-code-select {
            width: 120px;
            padding: 14px 12px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            color: #1a1a1a;
            background: #ffffff;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
        }

        .country-code-select:focus {
            outline: none;
            border-color: #ffa41f;
            box-shadow: 0 0 0 4px rgba(255, 164, 31, 0.1);
        }

        .phone-input-flex {
            flex: 1;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
