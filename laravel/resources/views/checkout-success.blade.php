<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - WizName</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        /* Success Modal Overlay */
        .success-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            animation: fadeIn 0.5s ease forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        /* Success Content */
        .success-content {
            text-align: center;
            opacity: 0;
            width: 90%;
            max-width: 600px;
            animation: slideUp 0.6s ease 0.3s forwards;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 40px rgba(16, 185, 129, 0.5);
            animation: successPop 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.5s backwards;
        }

        @keyframes successPop {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .success-icon i {
            font-size: 60px;
            color: white;
        }

        .success-title {
            font-size: 42px;
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: titleSlide 0.8s ease-out 0.7s backwards;
        }

        @keyframes titleSlide {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 40px;
            animation: titleSlide 0.8s ease-out 0.9s backwards;
        }

        .order-details {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            animation: titleSlide 0.8s ease-out 1.1s backwards;
        }

        .order-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .order-row:last-child {
            border-bottom: none;
        }

        .order-label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        .order-value {
            color: white;
            font-weight: 600;
        }

        .order-number {
            color: #ffd700;
            font-size: 18px;
        }

        .domains-list {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: titleSlide 0.8s ease-out 1.3s backwards;
        }

        .domains-title {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .domain-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
        }

        .domain-item.show {
            animation: itemSlide 0.5s ease forwards;
        }

        @keyframes itemSlide {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .domain-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px) translateY(0);
        }

        .domain-item:last-child {
            margin-bottom: 0;
        }

        .domain-name {
            font-size: 20px;
            font-weight: 700;
            color: white;
        }

        .domain-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            animation: badgePulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .btn-dashboard {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 18px 48px;
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 40px rgba(255, 164, 31, 0.5);
            text-decoration: none;
            animation: titleSlide 0.8s ease-out 1.5s backwards;
        }

        .btn-dashboard:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(255, 164, 31, 0.6);
            color: white;
        }

        .btn-dashboard i {
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="success-overlay">
        <div class="success-content">
            <div class="success-icon">
                <i class="fa-solid fa-check"></i>
            </div>
            <h1 class="success-title">Payment Successful!</h1>
            <p class="success-subtitle">Your order has been placed successfully</p>
            
            <div class="order-details">
                <div class="order-row">
                    <span class="order-label">Order Number:</span>
                    <span class="order-value order-number">{{ $order->order_number }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Order Date:</span>
                    <span class="order-value">{{ $order->created_at->format('M d, Y') }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Total Amount:</span>
                    <span class="order-value">${{ number_format($order->total, 2) }}</span>
                </div>
                <div class="order-row">
                    <span class="order-label">Payment Status:</span>
                    <span class="order-value" style="color: #10b981;">{{ ucfirst($order->status) }}</span>
                </div>
            </div>

            <div class="domains-list">
                <div class="domains-title">Your New Items</div>
                <div id="purchasedDomains">
                    @foreach($order->items as $index => $item)
                    <div class="domain-item" style="animation-delay: {{ 1.5 + ($index * 0.2) }}s">
                        <div class="domain-name">{{ $item->item_name }}</div>
                        <div class="domain-badge">Now is Yours!</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('user.dashboard') }}" class="btn-dashboard">
                <i class="fa-solid fa-tachometer-alt"></i>
                Go to Dashboard
            </a>
        </div>
    </div>

    <script>
        // Animate domain items
        setTimeout(() => {
            document.querySelectorAll('.domain-item').forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('show');
                }, index * 200);
            });
        }, 1500);
    </script>
</body>
</html>
