<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Domain Availability Check - WizName</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            padding: 0;
            color: #2d3748;
        }

        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .info-card {
            background: #003155;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 12px rgba(0, 49, 85, 0.2);
        }

        .info-icon {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-icon svg {
            color: white;
        }

        .info-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-text {
            font-size: 18px;
            font-weight: 600;
            color: white;
        }

        .info-example {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
            font-style: italic;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInDown 0.6s ease-out;
        }

        .logo {
            font-size: 32px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .logo-accent {
            color: #ffa41f;
        }

        .tagline {
            color: #718096;
            font-size: 14px;
            font-weight: 500;
        }

        /* Toggle Navigation */
        .toggle-navigation {
            display: flex;
            gap: 16px;
            margin: 30px 0;
            padding: 8px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .toggle-btn {
            flex: 1;
            padding: 16px 28px;
            background: transparent;
            border: none;
            color: #64748b;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            border-radius: 12px;
            overflow: hidden;
        }

        .toggle-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 164, 31, 0.1) 0%, rgba(255, 140, 0, 0.1) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .toggle-btn:hover::before {
            opacity: 1;
        }

        .toggle-btn:hover {
            color: #2d3748;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .toggle-btn.active {
            color: white;
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            box-shadow: 0 4px 16px rgba(255, 164, 31, 0.4);
            transform: translateY(-2px);
        }

        .toggle-btn.active::before {
            opacity: 0;
        }

        .toggle-btn span,
        .toggle-btn svg {
            position: relative;
            z-index: 1;
        }

        /* Content Sections */
        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
            animation: fadeIn 0.4s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Price List Section */
        .price-list-container {
            max-width: 1390px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            color: #2d3748;
            text-align: center;
            margin-bottom: 12px;
        }

        .section-subtitle {
            font-size: 16px;
            color: #718096;
            text-align: center;
            margin-bottom: 40px;
        }

        .pricing-grid {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .pricing-category {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .category-title {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #ffa41f;
        }

        .price-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .whois-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 164, 31, 0.3);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(10px);
            animation: fadeInUp 0.6s ease-out 0.2s both;
            margin-top: 30px;
        }
        .price-card {
            background: linear-gradient(to bottom, #ffffff, #f7fafc);
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
        }

        .price-card:hover {
            transform: translateY(-4px);
            border-color: #ffa41f;
            box-shadow: 0 8px 16px rgba(255, 164, 31, 0.2);
        }

        .price-card.featured {
            border-color: #ffa41f;
            background: linear-gradient(135deg, #fff9f0 0%, #ffffff 100%);
        }

        .featured-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(255, 164, 31, 0.4);
        }

        .tld-name {
            font-size: 28px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 12px;
        }

        .price {
            font-size: 24px;
            font-weight: 700;
            color: #ffa41f;
            margin-bottom: 16px;
        }

        .price span {
            font-size: 14px;
            font-weight: 500;
            color: #718096;
        }

        .btn-select {
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-select:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.4);
        }

        /* Name Generator Section */
        .name-generator-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .generator-input-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .generator-input {
            flex: 1;
            padding: 16px 20px;
            font-size: 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .generator-input:focus {
            outline: none;
            border-color: #ffa41f;
            box-shadow: 0 0 0 3px rgba(255, 164, 31, 0.1);
        }

        .btn-generate {
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: white;
            border: none;
            padding: 16px 32px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
        }

        .btn-generate:hover {
            background: linear-gradient(135deg, #ff8c00 0%, #ff7700 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 164, 31, 0.4);
        }

        .generated-names {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 16px;
        }

        .generated-name-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .generated-name-card:hover {
            border-color: #ffa41f;
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.2);
        }

        .generated-name {
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }

        /* Pricing Table Styles */
        .price-list-container {
            background: transparent;
            padding: 20px;
        }

        .pricing-table-wrapper {
            /* background: rgba(255, 255, 255, 0.05); */
            border-radius: 12px;
            /* overflow: hidden; */
            /* box-shadow: 0 2px 8px rgba(0,0,0,0.2); */
            /* backdrop-filter: blur(10px); */
        }

        .pricing-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pricing-table th {
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: white;
            padding: 16px;
            text-align: left;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .pricing-table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: background 0.2s ease;
        }

        .pricing-table tbody tr:hover {
            background: #f7fafc;
        }

        .pricing-table td {
            padding: 16px;
            color: #2d3748;
            font-size: 15px;
        }

        .pricing-table td:first-child {
            font-weight: 700;
            color: #ffa41f;
            font-size: 16px;
        }

        .pagination-info {
            margin-top: 20px;
            text-align: center;
            color: #718096;
            font-size: 14px;
        }

        /* Name Generator Styles */

        /* Search Bar Section */
        .search-section {
            background: transparent;
            border-radius: 12px;
            padding: 0;
            margin-bottom: 50px;
        }

        .search-label {
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
            display: block;
        }

        .search-wrapper {
            position: relative;
            display: flex;
            gap: 12px;
            align-items: center;
            width: 1390px;
        }

        /* WHOIS Info Icon in Search Bar */
        .whois-icon-wrapper {
            position: absolute;
            right: 432px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            display: none;
        }

        .whois-icon-wrapper.visible {
            display: block;
        }

        .whois-info-icon {
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(255, 164, 31, 0.3);
            position: relative;
            left: 125px;
        }

        .whois-info-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.5);
        }

        .whois-info-icon svg {
            width: 14px;
            height: 14px;
        }

        /* Hover Popup WHOIS Card */
        .whois-hover-popup {
            position: absolute;
            top: calc(100% + 20px);
            right: -280px;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            border: 2px solid #ffa41f;
            width: 350px;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .whois-hover-popup.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }

        .whois-hover-popup::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 155px;
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-bottom: 8px solid #ffa41f;
        }

        .whois-popup-header {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .whois-popup-title {
            font-size: 16px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .whois-popup-subtitle {
            font-size: 11px;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .whois-popup-item {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .whois-popup-item:last-child {
            border-bottom: none;
        }

        .whois-popup-label {
            font-size: 11px;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .whois-popup-value {
            font-size: 13px;
            color: #2d3748;
            font-weight: 600;
        }

        .whois-popup-year {
            font-size: 20px;
            font-weight: 800;
            color: #ffa41f;
        }

        .whois-popup-ns-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .whois-popup-ns-item {
            padding: 4px 0;
            font-size: 12px;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .whois-popup-ns-item::before {
            content: '▸';
            color: #ffa41f;
            font-weight: bold;
        }

        .search-input {
            flex: 1;
            padding: 16px 20px;
            font-size: 18px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: #ffa41f;
            box-shadow: 0 0 0 3px rgba(255, 164, 31, 0.1);
        }

        .search-button {
            background: #fbab32;
            color: white;
            border: none;
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(255, 164, 31, 0.25);
            white-space: nowrap;
        }

        .search-button:hover {
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 164, 31, 0.3);
        }

        .search-button:active {
            transform: translateY(0);
        }

        .search-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .search-button svg {
            width: 20px;
            height: 20px;
        }

        .search-status {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 120px;
            font-size: 14px;
            font-weight: 600;
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #ffa41f;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: none;
        }

        .spinner.active {
            display: block;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Two Column Layout - Adapts based on WHOIS visibility */
        .content-grid {
            position: relative;
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            width: 100%;
        }

        /* When WHOIS is visible, create two columns */
        .content-grid:has(.whois-card.visible) {
            grid-template-columns: 1fr 380px;
        }

        /* Left Column */
        .results-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            min-width: 0; /* Prevent overflow */
        }

        .status-section {
            background: white;
            border-radius: 16px;
            padding: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            animation: fadeInUp 0.6s ease-out 0.1s both;
            display: none;
            width: 1260px;
            margin-top: 20px;
            overflow: hidden;
        }

        /* Modern Available Status Design */
        .status-available {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
            border: 1px dashed #10b981;
        }

        .status-available .status-content {
            padding: 24px 28px;
            position: relative;
        }

        /* Two Column Layout */
        .status-layout {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 24px;
            align-items: center;
        }

        .status-left {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        /* Celebration Elements - Compact */
        .celebration-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .celebration-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
            animation: celebrationPulse 2s ease-in-out infinite;
            flex-shrink: 0;
        }

        .celebration-icon svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        @keyframes celebrationPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 8px 20px rgba(16, 185, 129, 0.5);
            }
        }

        .celebration-text {
            flex: 1;
        }

        .celebration-title {
            font-size: 18px;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .celebration-subtitle {
            font-size: 13px;
            color: #1f2937;
            font-weight: 500;
            line-height: 1.4;
        }

        /* Domain Name Display - Compact */
        .domain-name-display {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            word-break: break-word;
            line-height: 1.3;
        }

        /* Price Section - Right Side */
        .status-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 16px;
        }

        .price-tag {
            display: flex;
            flex-direction: row;

            align-items: center;
            gap: 8px;
            padding: 20px;
            /* background: #f3f4f6; */
            border-radius: 12px;
            min-width: 150px;
            /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); */
            /* border: 1px solid #e5e7eb; */
        }

        .price-old {
            font-size: 14px;
            color: #9ca3af;
            font-weight: 600;
            text-decoration: line-through;
        }

        .price-amount {
            font-size: 32px;
            font-weight: 900;
            color: #1f2937;
            line-height: 1;
        }

        .price-period {
            font-size: 13px;
            color: #6b7280;
            font-weight: 600;
        }

        /* Modern CTA Button - Compact */
        .btn-add-domain {
            background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .btn-add-domain::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-add-domain:hover::before {
            left: 100%;
        }

        .btn-add-domain:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(255, 164, 31, 0.4);
        }

        .btn-add-domain:active {
            transform: translateY(0);
        }

        .btn-add-domain.added {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            cursor: not-allowed;
        }

        .btn-add-domain svg {
            width: 18px;
            height: 18px;
        }



        .status-section.visible {
            display: block;
        }

        .status-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available .status-badge {
            background: #d4edda;
            color: #155724;
        }

        .status-taken .status-badge {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            font-size: 14px;
            padding: 8px 16px;
            box-shadow: 0 2px 8px rgba(238, 90, 111, 0.3);
        }

        .status-error .status-badge {
            background: #fff3cd;
            color: #856404;
        }

        .status-message {
            font-size: 16px;
            color: #2d3748;
            line-height: 1.7;
        }

        .status-taken .status-message {
            background: linear-gradient(to right, #fff5f5, #ffffff);
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #ff6b6b;
            margin-top: 15px;
        }

        .price-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .price-label {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
        }

        .price-value {
            font-size: 24px;
            font-weight: 700;
            color: #ffa41f;
        }

        .btn-add-cart {
            background: #ffa41f;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(255, 164, 31, 0.3);
        }

        .btn-add-cart:hover {
            background: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.4);
        }

        .suggestions-section {
            margin-top: 30px;
            width: 1260px;
        }

        .suggestions-title {
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
        }

        .suggestions-count {
            font-size: 14px;
            color: #718096;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .suggestions-list-container {
            max-height: 600px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .suggestions-list-container::-webkit-scrollbar {
            width: 8px;
        }

        .suggestions-list-container::-webkit-scrollbar-track {
            background: white;
            border-radius: 4px;
            border: 1px solid #ffa41f;
        }

        .suggestions-list-container::-webkit-scrollbar-thumb {
            background: #ffa41f;
            border-radius: 4px;
        }

        .suggestions-list-container::-webkit-scrollbar-thumb:hover {
            background: #e69619;
        }

        .suggestion-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 0;
            margin-bottom: 0;
            transition: all 0.3s ease;
            border-bottom: 1px solid #e5e7eb;
            cursor: pointer;
        }

        .suggestion-card:last-child {
            border-bottom: none;
        }

        .suggestion-card:hover {
            background: rgba(255, 164, 31, 0.08);
            transform: translateX(6px);
            box-shadow: 0 2px 8px rgba(255, 164, 31, 0.15);
        }

        .suggestion-domain {
            flex: 1;
            font-size: 20px;
            font-weight: 500;
            color: #000000;
        }

        .suggestion-icon {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .suggestion-name {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
        }

        .suggestion-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .suggestion-price {
            font-size: 16px;
            font-weight: 700;
            color: #7a7a7a;
            min-width: 60px;
            text-align: right;
        }

        .btn-add-to-cart {
            background: #fbab32;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 6px rgba(255, 164, 31, 0.25);
        }

        .btn-add-to-cart:hover {
            background: #ffa940;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
        }

        .btn-add-to-cart svg {
            width: 16px;
            height: 16px;
        }

        .loading-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .dot-pulse {
            position: relative;
            left: -9999px;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #ffa41f;
            color: #ffa41f;
            box-shadow: 9984px 0 0 0 #ffa41f, 9999px 0 0 0 #ffa41f, 10014px 0 0 0 #ffa41f;
            animation: dot-pulse 1.5s infinite linear;
        }

        .dot-pulse__dot {
            position: absolute;
            width: 10px;
            height: 10px;
            border-radius: 5px;
            background-color: #ffa41f;
        }

        @keyframes dot-pulse {
            0% {
                box-shadow: 9984px 0 0 -5px #ffa41f, 9999px 0 0 0 #ffa41f, 10014px 0 0 5px #ffa41f;
            }
            25% {
                box-shadow: 9984px 0 0 0 #ffa41f, 9999px 0 0 -5px #ffa41f, 10014px 0 0 0 #ffa41f;
            }
            50% {
                box-shadow: 9984px 0 0 5px #ffa41f, 9999px 0 0 0 #ffa41f, 10014px 0 0 -5px #ffa41f;
            }
            75% {
                box-shadow: 9984px 0 0 0 #ffa41f, 9999px 0 0 5px #ffa41f, 10014px 0 0 0 #ffa41f;
            }
            100% {
                box-shadow: 9984px 0 0 -5px #ffa41f, 9999px 0 0 0 #ffa41f, 10014px 0 0 5px #ffa41f;
            }
        }

        /* Loading Text for Suggestions */
        .suggestions-loading-text {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-top: 20px;
            animation: fadeInUp 0.6s ease-out;
        }

        .loading-text-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .loading-text {
            font-size: 16px;
            font-weight: 600;
            color: #718096;
        }

        /* Right Column - WHOIS Card */
        .whois-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border: 2px solid #ffa41f;
            position: sticky;
            top: 20px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
            display: none;
            animation: slideInRight 0.5s ease-out;
        }

        /* Scrollbar for WHOIS card */
        .whois-card::-webkit-scrollbar {
            width: 6px;
        }

        .whois-card::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .whois-card::-webkit-scrollbar-thumb {
            background: #ffa41f;
            border-radius: 3px;
        }

        .whois-card::-webkit-scrollbar-thumb:hover {
            background: #e69619;
        }

        .whois-card.visible {
            display: block;
        }

        .result-message {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 20px;
        }

        .result-domain-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
            padding: 15px 20px;
            background: #f7fafc;
            border-radius: 8px;
        }

        .result-domain-name {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
        }

        .result-price {
            font-size: 24px;
            font-weight: 700;
            color: #ffa41f;
        }

        .btn-cart-main {
            background: #ffa41f;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
        }

        .btn-cart-main:hover {
            background: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(255, 164, 31, 0.4);
        }

        .main-loading-spinner {
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            animation: fadeIn 0.3s ease-in;
        }

        .main-loading-spinner.active {
            display: flex;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .btn-cart-main svg {
            width: 20px;
            height: 20px;
        }

        .whois-card.visible {
            display: block;
        }

        .whois-header {
            margin-bottom: 25px;
        }

        .whois-title {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .whois-subtitle {
            font-size: 13px;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .whois-item {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .whois-item:last-child {
            border-bottom: none;
        }

        .whois-item-label {
            font-size: 12px;
            color: #718096;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .whois-item-value {
            font-size: 15px;
            color: #2d3748;
            font-weight: 600;
        }

        .whois-year {
            font-size: 28px;
            font-weight: 800;
            color: #ffa41f;
        }

        .ns-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .ns-item {
            padding: 8px 0;
            font-size: 14px;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ns-item::before {
            content: '▸';
            color: #ffa41f;
            font-weight: bold;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 1024px) {
            .content-grid:has(.whois-card.visible) {
                grid-template-columns: 1fr;
            }
            
            .whois-card {
                position: static;
                max-height: none;
            }
        }

        @media (max-width: 768px) {
            .search-section {
                padding: 25px;
            }

            .search-wrapper {
                flex-direction: column;
                align-items: stretch;
            }

            .search-status {
                justify-content: center;
            }

            .price-info {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        /* Sticky Cart Footer */
        .cart-sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #003155;
            backdrop-filter: blur(10px);
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
            padding: 16px 20px;
            z-index: 1000;
            transform: translateY(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-top: 1px solid #ffffff;
        }

        .cart-sticky-footer.hidden {
            transform: translateY(100%);
            pointer-events: none;
        }

        .cart-footer-content {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .cart-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .cart-icon-wrapper {
            position: relative;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-icon-wrapper svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ff3b3b;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .cart-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .cart-items-text {
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .cart-total {
            color: white;
            font-size: 20px;
            font-weight: 800;
        }

        .cart-actions {
            display: flex;
            gap: 12px;
        }

        .btn-view-cart,
        .btn-checkout {
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-view-cart {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-view-cart:hover {
            background: white;
            color: #ffa41f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-checkout {
            background: #ffa41f;
            color: white;
            border: 2px solid #ffa41f;
        }

        .btn-checkout:hover {
            background: #e69619;
            color: white;
            border-color: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.4);
        }

        /* Success Notification */
        .cart-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 16px 24px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.4);
            z-index: 2000;
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateX(400px);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .cart-notification.show {
            transform: translateX(0);
        }

        .cart-notification-icon {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }

        .cart-notification-text {
            font-size: 15px;
            font-weight: 600;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .cart-footer-content {
                flex-direction: column;
                gap: 12px;
            }

            .cart-actions {
                width: 100%;
            }

            .btn-view-cart,
            .btn-checkout {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    @include('components.header')
    
    <div class="container">
       
        <div class="search-container">
            <div class="logo">
                Wiz<span class="logo-accent">Name</span>
            </div>
            <div class="tagline">Domain Availability Checker</div>
        </div>

        <!-- Toggle Navigation -->
        <div class="toggle-navigation">
            <a href="{{ route('domain.check') }}" class="toggle-btn {{ ($section ?? 'search') === 'search' ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <span>Domain Search</span>
            </a>
            <a href="{{ route('domain.price.list') }}" class="toggle-btn {{ ($section ?? 'search') === 'price-list' ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <span>Price List</span>
            </a>
            <a href="{{ route('domain.name.generator') }}" class="toggle-btn {{ ($section ?? 'search') === 'name-generator' ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <span>Name Generator</span>
            </a>
        </div>

        <!-- Domain Search Section -->
        <div id="domain-search-section" class="content-section {{ ($section ?? 'search') === 'search' ? 'active' : '' }}">
            <div class="main-container">
        <!-- Search Bar Section --><label class="search-label">Search for your perfect domain</label>
            <div class="search-wrapper">
                <input 
                    type="text" 
                    class="search-input" 
                    id="domainInput" 
                    placeholder="Enter domain name (e.g., example.com)"
                    value="{{ request('domain_name', '') }}"
                >
                
                <!-- WHOIS Info Icon -->
                <div class="whois-icon-wrapper" id="whoisIconWrapper">
                    <div class="whois-info-icon" id="whoisInfoIcon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                    </div>
                    
                    <!-- Hover Popup -->
                    <div class="whois-hover-popup" id="whoisHoverPopup">
                        <div class="whois-popup-header">
                            <div class="whois-popup-title">Domain Information</div>
                            <div class="whois-popup-subtitle">WHOIS Data</div>
                        </div>

                        <div class="whois-popup-item">
                            <div class="whois-popup-label">Registered</div>
                            <div class="whois-popup-value">
                                <span class="whois-popup-year" id="popupRegisteredYear"></span>
                            </div>
                            <div style="font-size: 11px; color: #718096; margin-top: 2px;" id="popupRegisteredDate"></div>
                        </div>

                        <div class="whois-popup-item">
                            <div class="whois-popup-label">Expires</div>
                            <div class="whois-popup-value" id="popupExpiresDate"></div>
                        </div>

                        <div class="whois-popup-item" id="popupRegistrarSection" style="display: none;">
                            <div class="whois-popup-label">Registrar</div>
                            <div class="whois-popup-value" id="popupRegistrarName"></div>
                        </div>

                        <div class="whois-popup-item" id="popupNsSection" style="display: none;">
                            <div class="whois-popup-label">Name Servers</div>
                            <ul class="whois-popup-ns-list" id="popupNsList"></ul>
                        </div>
                    </div>
                </div>
                
                <button class="search-button" id="searchButton">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    Search
                </button>
                <div class="search-status">
                    <div class="spinner" id="loadingSpinner"></div>
                    <span id="statusText"></span>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="content-grid">
            <!-- Left Column: Results -->
            <div class="results-section">
                <!-- Status Section -->
                <div class="status-section" id="statusSection">
                    <div class="status-header">
                        <span class="status-badge" id="statusBadge"></span>
                    </div>
                    <div class="status-message" id="statusMessage"></div>
                    <div class="price-info" id="priceInfo" style="display: none;">
                        <div>
                            <div class="price-label">Registration Price</div>
                            <div class="price-value" id="priceValue"></div>
                        </div>
                        <button class="btn-add-cart">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            Add to cart
                        </button>
                    </div>
                </div>
                
                <!-- Loading Text for Suggestions -->
                <div id="suggestionsLoadingText" class="suggestions-loading-text" style="display: none;">
                    <div class="loading-text-content">
                        <div class="dot-pulse"><div class="dot-pulse__dot"></div></div>
                        <span class="loading-text">Loading available suggestions...</span>
                    </div>
                </div>

                <!-- Loading Spinner -->
                <div class="main-loading-spinner">
                    <div class="dot-pulse"><div class="dot-pulse__dot"></div></div>
                </div>

                <!-- Suggestions Section -->
                <div class="suggestions-section" id="suggestionsSection" style="display: none;">
                    <div class="suggestions-title">Available Domain Alternatives</div>
                    <div class="suggestions-count" id="suggestionsCount"></div>
                    <div class="suggestions-list-container">
                        <div id="suggestionsList"></div>
                    </div>
                </div>
            </div>

            <!-- Right Column: WHOIS Card -->
            <div class="whois-card" id="whoisCard">
                <div class="whois-header">
                    <div class="whois-title">Domain Information</div>
                    <div class="whois-subtitle">WHOIS Data</div>
                </div>

                <div class="whois-item">
                    <div class="whois-item-label">Registered</div>
                    <div class="whois-item-value">
                        <span class="whois-year" id="registeredYear"></span>
                    </div>
                    <div style="font-size: 13px; color: #718096; margin-top: 4px;" id="registeredDate"></div>
                </div>

                <div class="whois-item">
                    <div class="whois-item-label">Expires</div>
                    <div class="whois-item-value" id="expiresDate"></div>
                </div>

                <div class="whois-item" id="registrarSection" style="display: none;">
                    <div class="whois-item-label">Registrar</div>
                    <div class="whois-item-value" id="registrarName"></div>
                </div>

                <div class="whois-item" id="nsSection" style="display: none;">
                    <div class="whois-item-label">Name Servers</div>
                    <ul class="ns-list" id="nsList"></ul>
                </div>
            </div>
        </div>
            </div>
        </div>
        </div>
        <!-- End Domain Search Section -->
        <!-- Price List Section -->
        <div id="price-list-section" class="content-section {{ ($section ?? 'search') === 'price-list' ? 'active' : '' }}">
            <div class="price-list-container" style="background: transparent;">
                <h2 class="section-title">Domain Extension Pricing</h2>
                <p class="section-subtitle">Browse pricing for all available domain extensions</p>
                
                <!-- Search -->
                <div class="search-wrapper" style="margin-bottom: 30px;">
                    <input type="text" id="priceSearchInput" class="search-input" placeholder="Search TLD (e.g., com, net, org)..." style="flex: 1;">
                    <button id="priceSearchBtn" class="search-button">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                        Search
                    </button>
                </div>

                <!-- Pricing Table -->
                <div class="pricing-table-wrapper">
                    <table class="pricing-table">
                        <thead>
                            <tr>
                                <th>Extension</th>
                                <th>Register Price</th>
                                <th>Renew Price</th>
                                <th>ICANN Fee</th>
                            </tr>
                        </thead>
                        <tbody id="pricingTableBody">
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px;">
                                    <div class="loading-spinner"></div>
                                    Loading prices...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="pricesPagination" class="pagination-info" style="margin-top: 20px; text-align: center; color: #718096;"></div>
            </div>
        </div>
        <!-- End Price List Section -->

        <!-- Name Generator Section -->
        <div id="name-generator-section" class="content-section {{ ($section ?? 'search') === 'name-generator' ? 'active' : '' }}">
            <div class="name-generator-container" style="padding: 100px 20px; text-align: center;">
                <h2 style="color: #718096; font-size: 28px; margin-bottom: 12px;">Coming Soon</h2>
                <p style="color: #9ca3af; font-size: 16px;">The domain name generator feature will be available soon.</p>
            </div>
        </div>
        <!-- End Name Generator Section -->

    </div>

    <script>
        // CSRF Token setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // DOM Elements
        const domainInput = document.getElementById('domainInput');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const statusText = document.getElementById('statusText');
        const statusSection = document.getElementById('statusSection');
        const statusBadge = document.getElementById('statusBadge');
        const statusMessage = document.getElementById('statusMessage');
        const priceInfo = document.getElementById('priceInfo');
        const priceValue = document.getElementById('priceValue');
        const suggestionsSection = document.getElementById('suggestionsSection');
        const suggestionsList = document.getElementById('suggestionsList');
        const whoisCard = document.getElementById('whoisCard');
        const mainLoadingSpinner = document.querySelector('.main-loading-spinner');
        const suggestionsLoadingText = document.getElementById('suggestionsLoadingText');
        
        // WHOIS Icon Popup Elements
        const whoisIconWrapper = document.getElementById('whoisIconWrapper');
        const whoisInfoIcon = document.getElementById('whoisInfoIcon');
        const whoisHoverPopup = document.getElementById('whoisHoverPopup');
        
        // Store current WHOIS data
        let currentWhoisData = null;
        
        // WHOIS Icon Hover Event Handlers
        if (whoisIconWrapper && whoisInfoIcon && whoisHoverPopup) {
            whoisInfoIcon.addEventListener('mouseenter', () => {
                whoisHoverPopup.classList.add('show');
            });
            
            whoisIconWrapper.addEventListener('mouseleave', () => {
                whoisHoverPopup.classList.remove('show');
            });
            
            // Keep popup open when hovering over it
            whoisHoverPopup.addEventListener('mouseenter', () => {
                whoisHoverPopup.classList.add('show');
            });
            
            whoisHoverPopup.addEventListener('mouseleave', () => {
                whoisHoverPopup.classList.remove('show');
            });
        }

        let debounceTimer;
        let currentDomain = '';
        let suggestionsOffset = 0;laravel/resources/views/admin
        let hasMoreSuggestions = true;
        let isLoadingSuggestions = false;
        let addedDomains = new Set(); // Track added domains to prevent duplicates
        let domainsInCart = new Set(@json($cartDomains ?? [])); // Track domains already in cart from PHP
        
        // Also load from sessionStorage as fallback (for recently added items)
        const savedCartDomains = sessionStorage.getItem('cartDomains');
        if (savedCartDomains) {
            try {
                const savedDomains = JSON.parse(savedCartDomains);
                savedDomains.forEach(domain => domainsInCart.add(domain));
                console.log('[INIT] Merged sessionStorage cart domains');
            } catch (e) {
                console.error('[INIT] Error loading cart domains from sessionStorage:', e);
            }
        }
        
        console.log('[INIT] Cart domains loaded from PHP:', Array.from(domainsInCart));
        
        // AbortControllers for cancelling requests
        let domainCheckAbortController = null;
        let suggestionsAbortController = null;

        // Debounced domain check with request cancellation
        domainInput.addEventListener('input', (e) => {
            const domain = e.target.value.trim();
            
            clearTimeout(debounceTimer);
            
            // If input is cleared, immediately cancel all requests and reset UI
            if (domain.length === 0) {
                cancelAllRequests();
                resetUI();
                return;
            }

            statusText.textContent = 'Typing...';
            
            debounceTimer = setTimeout(() => {
                checkDomain(domain);
            }, 300); // Reduced from 500ms to 300ms for faster response
        });

        // Search button click handler
        const searchButton = document.getElementById('searchButton');
        searchButton.addEventListener('click', () => {
            const domain = domainInput.value.trim();
            if (domain.length > 0) {
                clearTimeout(debounceTimer);
                checkDomain(domain);
            }
        });

        // Enter key support for search input
        domainInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                const domain = domainInput.value.trim();
                if (domain.length > 0) {
                    clearTimeout(debounceTimer);
                    checkDomain(domain);
                }
            }
        });

        // Load cart data on page load to populate footer
        async function loadCartData() {
            try {
                console.log('[loadCartData] Fetching cart data...');
                const response = await fetch('{{ url("/cart/count") }}', {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                
                console.log('[loadCartData] Response status:', response.status);
                
                if (response.ok) {
                    const data = await response.json();
                    console.log('[loadCartData] Cart data received:', data);
                    console.log('[loadCartData] Count:', data.count, 'Total:', data.total);
                    
                    if (data.count > 0) {
                        console.log('[loadCartData] Updating footer with cart data');
                        updateCartFooter({
                            count: data.count,
                            total: parseFloat(data.total)
                        });
                    } else {
                        console.log('[loadCartData] Cart is empty, count:', data.count);
                    }
                } else {
                    console.error('[loadCartData] Failed to fetch cart data:', response.status, response.statusText);
                    const text = await response.text();
                    console.error('[loadCartData] Response:', text);
                }
            } catch (error) {
                console.error('[loadCartData] Error:', error);
            }
        }
        
        // Load cart data on page load
        loadCartData();

        // WHOIS card close button
        const whoisClose = document.getElementById('whoisClose');
        if (whoisClose) {
            whoisClose.addEventListener('click', () => {
                whoisCard.classList.remove('visible');
            });
        }

        // Restore previous search from sessionStorage if available
        const savedDomain = sessionStorage.getItem('lastSearchedDomain');
        const savedResults = sessionStorage.getItem('lastSearchResults');
            
        if (savedDomain && savedResults) {
                console.log('[RESTORE] Found saved search:', savedDomain);
                
                // Restore the search input if empty or matches saved domain
                if (!domainInput.value || domainInput.value === savedDomain) {
                    domainInput.value = savedDomain;
                }
                
                // Restore the results
                try {
                    const data = JSON.parse(savedResults);
                    console.log('[RESTORE] Restoring search results');
                    showResults(data);
                    
                    // Also restore suggestions if they were loaded
                    const savedSuggestions = sessionStorage.getItem('lastSuggestions');
                    if (savedSuggestions) {
                        try {
                            const suggestionsData = JSON.parse(savedSuggestions);
                            console.log('[RESTORE] Restoring suggestions:', suggestionsData.length, 'items');
                            
                            if (suggestionsData && suggestionsData.length > 0) {
                                currentDomain = savedDomain;
                                suggestionsSection.style.display = 'block';
                                suggestionsList.innerHTML = '';
                                addedDomains.clear();
                                
                                // Restore each suggestion
                                suggestionsData.forEach(suggestion => {
                                    // Skip if already added (prevent duplicates)
                                    if (addedDomains.has(suggestion.domain)) {
                                        return;
                                    }
                                    
                                    addedDomains.add(suggestion.domain);
                                    
                                    // Create suggestion card matching original structure
                                    const card = document.createElement('div');
                                    card.className = 'suggestion-card';
                                    card.setAttribute('data-domain', suggestion.domain);
                                    
                                    // Format price
                                    const formattedPrice = `$${suggestion.price.toFixed(2)}/yr`;
                                    
                                    // Check if domain is already in cart
                                    const isInCart = domainsInCart.has(suggestion.domain);
                                    console.log(`Checking ${suggestion.domain}: in cart = ${isInCart}`);
                                    
                                    card.innerHTML = `
                                        <div class="suggestion-domain">${suggestion.domain}</div>
                                        <div class="suggestion-actions">
                                            <div class="suggestion-price">${formattedPrice}</div>
                                            <button class="btn-add-to-cart" 
                                                data-domain="${suggestion.domain}" 
                                                onclick="addToCart('${suggestion.domain}', ${suggestion.price})" 
                                                ${isInCart ? 'disabled data-in-cart="true"' : ''}
                                                style="${isInCart ? 'background: #10b981; border-color: #10b981; cursor: not-allowed;' : ''}">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="9" cy="21" r="1"></circle>
                                                    <circle cx="20" cy="21" r="1"></circle>
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                                </svg>
                                                ${isInCart ? '✓ Added' : 'Add to Cart'}
                                            </button>
                                        </div>
                                    `;
                                    suggestionsList.appendChild(card);
                                });
                                
                                // Update count
                                const countElement = document.getElementById('suggestionsCount');
                                if (countElement) {
                                    const totalCount = suggestionsData.length;
                                    countElement.textContent = `${totalCount} available domain${totalCount !== 1 ? 's' : ''} found`;
                                }
                            }
                        } catch (err) {
                            console.error('Error restoring suggestions:', err);
                        }
                    }
                } catch (e) {
                    console.error('Error restoring search results:', e);
                    sessionStorage.removeItem('lastSearchedDomain');
                    sessionStorage.removeItem('lastSearchResults');
                    sessionStorage.removeItem('lastSuggestions');
                }
            } else if (domainInput.value) {
                // Check on page load if domain parameter exists
                checkDomain(domainInput.value);
            }

        async function checkDomain(domain) {
            // Cancel any previous domain check request
            if (domainCheckAbortController) {
                domainCheckAbortController.abort();
            }
            
            // Cancel any ongoing suggestions loading
            if (suggestionsAbortController) {
                suggestionsAbortController.abort();
            }
            
            // Create new AbortController for this request
            domainCheckAbortController = new AbortController();
            
            // Show main loading spinner
            mainLoadingSpinner.classList.add('active');
            loadingSpinner.classList.add('active');
            statusText.textContent = 'Checking domain...';

            // Hide previous results
            statusSection.classList.remove('visible');
            suggestionsSection.style.display = 'none';
            whoisCard.classList.remove('visible');

            try {
                const response = await fetch('{{ route("api.domain.check") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ domain_name: domain }),
                    signal: domainCheckAbortController.signal
                });

                const data = await response.json();

                // Hide main loading spinner
                mainLoadingSpinner.classList.remove('active');
                loadingSpinner.classList.remove('active');
                statusText.textContent = '';

                // Check for validation errors
                if (response.status === 400 || response.status === 422) {
                    if (data.error) {
                        showError(data.error);
                    } else if (data.errors && data.errors.domain_name) {
                        showError(data.errors.domain_name[0]);
                    } else if (data.message) {
                        showError(data.message);
                    } else {
                        showError('Invalid domain format. Please enter a valid domain name.');
                    }
                    return;
                }

                if (response.status === 500) {
                    showError(data.error || 'Server error. Please try again later.');
                    return;
                }

                if (data.error) {
                    showError(data.error);
                    return;
                }

                // Show results
                showResults(data);

                // Auto-load first batch of suggestions
                if (data.total_tlds) {
                    // Clear previous results completely
                    suggestionsList.innerHTML = '';
                    addedDomains.clear();
                    suggestionsSection.style.display = 'none'; // Hide initially
                    
                    // Remove any existing loading indicator
                    const existingIndicator = document.getElementById('loadingIndicator');
                    if (existingIndicator) {
                        existingIndicator.remove();
                    }
                    
                    currentDomain = domain;
                    suggestionsOffset = 0;
                    hasMoreSuggestions = true;
                    loadMoreSuggestions();
                }

            } catch (error) {
                // Ignore abort errors (they're intentional)
                if (error.name === 'AbortError') {
                    console.log('Domain check request was cancelled');
                    return;
                }
                
                console.error('Domain check error:', error);
                mainLoadingSpinner.classList.remove('active');
                loadingSpinner.classList.remove('active');
                statusText.textContent = '';
                showError('Network error. Please try again.');
            }
        }

        function showResults(data) {
            // Save to sessionStorage for restoration when returning from view-item
            sessionStorage.setItem('lastSearchedDomain', data.domain);
            sessionStorage.setItem('lastSearchResults', JSON.stringify(data));
            
            // Show status section
            statusSection.classList.add('visible');
            statusSection.className = 'status-section visible status-' + (data.available ? 'available' : 'taken');

            // Update status badge and message
            if (data.available) {
                statusBadge.style.display = 'none'; // Hide old badge
                const isInCart = domainsInCart.has(data.domain);
                console.log(`[showResults] Checking if "${data.domain}" is in cart:`, isInCart);
                console.log('[showResults] Cart domains:', Array.from(domainsInCart));
                
                statusMessage.innerHTML = `
                    <div class="status-content">
                        <div class="status-layout">
                            <!-- Left Column: Celebration + Domain -->
                            <div class="status-left">
                                <div class="celebration-header">
                                    <div class="celebration-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                        </svg>
                                    </div>
                                    <div class="celebration-text">
                                        <div class="celebration-title">Great News! It's Available! 🎉</div>
                                        <div class="celebration-subtitle">This domain is ready for you to claim</div>
                                    </div>
                                </div>
                                <div class="domain-name-display">${data.domain}</div>
                            </div>

                            <!-- Right Column: Price + Button -->
                            <div class="status-right">
                                <div class="price-tag">
                                    <span class="price-old" data-price-usd="${(parseFloat(data.price) * 1.5).toFixed(2)}"></span>
                                    <span class="price-amount" data-price-usd="${parseFloat(data.price).toFixed(2)}"></span>
                                    <span class="price-period">/year</span>
                                </div>

                                <button class="btn-add-domain ${isInCart ? 'added' : ''}" 
                                    data-domain="${data.domain}" 
                                    onclick="addToCart('${data.domain}', ${data.price})" 
                                    ${isInCart ? 'disabled' : ''}>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        ${isInCart ? 
                                            '<polyline points="20 6 9 17 4 12"></polyline>' : 
                                            '<circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>'
                                        }
                                    </svg>
                                    ${isInCart ? 'Added' : 'Add to Cart'}
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                priceInfo.style.display = 'none'; // Hide old price display

                // Hide WHOIS card and icon
                whoisCard.classList.remove('visible');
                if (whoisIconWrapper) {
                    whoisIconWrapper.classList.remove('visible');
                }
            } else {
                statusBadge.textContent = '✕ Not Available';
                // Show specific domain extension that's not available
                statusMessage.innerHTML = `
                    <div style="display: flex; align-items: start; gap: 12px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ff6b6b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0; margin-top: 2px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                        <div>
                            <div style="font-size: 18px; font-weight: 700; color: #2d3748; margin-bottom: 6px;">
                                ${data.domain}
                            </div>
                            <div style="color: #718096; font-size: 15px;">
                                This domain is already registered. Check available alternatives below.
                            </div>
                        </div>
                    </div>
                `;
                priceInfo.style.display = 'none';

                // Show WHOIS data if available
                if (data.whois) {
                    showWhoisData(data.whois);
                }
            }

            // Show suggestions
            if (data.suggestions && data.suggestions.length > 0) {
                showSuggestions(data.suggestions);
            }
        }

        function showWhoisData(whois) {
            console.log('Showing WHOIS data:', whois);
            
            // Store WHOIS data
            currentWhoisData = whois;
            
            // Show WHOIS icon in search bar (NOT the right-side card)
            if (whoisIconWrapper) {
                whoisIconWrapper.classList.add('visible');
            }
            
            // Keep right-side WHOIS card hidden
            whoisCard.classList.remove('visible');

            // Only populate popup data
            if (whois.created) {
                const year = whois.created.split('-')[0];
                document.getElementById('popupRegisteredYear').textContent = year;
                document.getElementById('popupRegisteredDate').textContent = 'Full: ' + whois.created;
            } else {
                document.getElementById('popupRegisteredYear').textContent = 'N/A';
                document.getElementById('popupRegisteredDate').textContent = '';
            }

            // Expiration date
            if (whois.expires) {
                document.getElementById('popupExpiresDate').textContent = whois.expires;
            } else {
                document.getElementById('popupExpiresDate').textContent = 'N/A';
            }

            // Registrar
            if (whois.registrar) {
                document.getElementById('popupRegistrarSection').style.display = 'block';
                document.getElementById('popupRegistrarName').textContent = whois.registrar;
            } else {
                document.getElementById('popupRegistrarSection').style.display = 'none';
            }

            // Name servers
            if (whois.nameservers && whois.nameservers.length > 0) {
                document.getElementById('popupNsSection').style.display = 'block';
                const popupNsList = document.getElementById('popupNsList');
                popupNsList.innerHTML = '';
                whois.nameservers.forEach(ns => {
                    const li = document.createElement('li');
                    li.className = 'whois-popup-ns-item';
                    li.textContent = ns;
                    popupNsList.appendChild(li);
                });
            } else {
                document.getElementById('popupNsSection').style.display = 'none';
            }
            
            console.log('WHOIS icon is now visible, hover to see popup');
        }

        async function loadMoreSuggestions() {
            if (!hasMoreSuggestions || isLoadingSuggestions) return;

            // Create new AbortController for suggestions
            if (suggestionsAbortController) {
                suggestionsAbortController.abort();
            }
            suggestionsAbortController = new AbortController();

            isLoadingSuggestions = true;
            showLoadingIndicator(true);
            
            // Show loading text if this is the first batch
            if (suggestionsOffset === 0) {
                suggestionsLoadingText.style.display = 'block';
            }

            try {
                const response = await fetch('{{ route("api.domain.suggestions") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        domain_name: currentDomain,
                        offset: suggestionsOffset,
                        limit: 10
                    }),
                    signal: suggestionsAbortController.signal
                });

                const data = await response.json();

                console.log('Loaded batch:', {
                    offset: suggestionsOffset,
                    count: data.suggestions ? data.suggestions.length : 0,
                    hasMore: data.has_more
                });

                if (data.suggestions && data.suggestions.length > 0) {
                    appendSuggestions(data.suggestions);
                }

                suggestionsOffset += data.limit;
                hasMoreSuggestions = data.has_more;

                showLoadingIndicator(false);
                
                // Hide loading text once we have suggestions
                if (suggestionsList.children.length > 0) {
                    suggestionsLoadingText.style.display = 'none';
                }

                // If we got results but still have very few total, keep loading
                const totalCount = suggestionsList.children.length;
                if (hasMoreSuggestions && totalCount < 10) {
                    console.log('Continuing auto-load, total:', totalCount);
                    isLoadingSuggestions = false;
                    setTimeout(() => loadMoreSuggestions(), 300);
                    return;
                }

            } catch (error) {
                // Ignore abort errors (they're intentional)
                if (error.name === 'AbortError') {
                    console.log('Suggestions request was cancelled');
                    showLoadingIndicator(false);
                    suggestionsLoadingText.style.display = 'none';
                    return;
                }
                
                console.error('Error loading suggestions:', error);
                showLoadingIndicator(false);
                suggestionsLoadingText.style.display = 'none';
            } finally {
                isLoadingSuggestions = false;
            }
        }

        function showLoadingIndicator(show) {
            let indicator = document.getElementById('loadingIndicator');
            
            if (!indicator) {
                indicator = document.createElement('div');
                indicator.id = 'loadingIndicator';
                indicator.className = 'loading-indicator';
                indicator.innerHTML = '<div class="dot-pulse"><div class="dot-pulse__dot"></div></div>';
                document.querySelector('.suggestions-list-container').appendChild(indicator);
            }

            indicator.style.display = show ? 'flex' : 'none';
        }

        function appendSuggestions(suggestions) {
            if (!suggestionsSection.style.display || suggestionsSection.style.display === 'none') {
                suggestionsSection.style.display = 'block';
            }

            suggestions.forEach(suggestion => {
                // Handle both old format (string) and new format (object with price)
                const domainName = typeof suggestion === 'string' ? suggestion : suggestion.domain;
                const price = typeof suggestion === 'object' ? suggestion.price : 'N/A';
                
                // Skip if already added (prevent duplicates)
                if (addedDomains.has(domainName)) {
                    console.log('Skipping duplicate:', domainName);
                    return;
                }
                
                addedDomains.add(domainName);
                
                const card = document.createElement('div');
                card.className = 'suggestion-card';
                card.setAttribute('data-domain', suggestion.domain);
                
                // Format price with $ and 2 decimals
                const formattedPrice = typeof suggestion.price === 'number' 
                    ? `$${suggestion.price.toFixed(2)}/yr`
                    : `$${parseFloat(suggestion.price).toFixed(2)}/yr`;
                
                // Check if domain is already in cart
                const isInCart = domainsInCart.has(suggestion.domain);
                
                card.innerHTML = `
                    <div class="suggestion-domain">${suggestion.domain}</div>
                    <div class="suggestion-actions">
                        <div class="suggestion-price" data-price-usd="${suggestion.price}"></div>
                        <button class="btn-add-to-cart" 
                            data-domain="${suggestion.domain}" 
                            onclick="addToCart('${suggestion.domain}', ${suggestion.price})" 
                            ${isInCart ? 'disabled data-in-cart="true"' : ''}
                            style="${isInCart ? 'background: #10b981; border-color: #10b981; cursor: not-allowed;' : ''}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            ${isInCart ? '✓ Added' : 'Add to Cart'}
                        </button>
                    </div>
                `;
                suggestionsList.appendChild(card);
            });

            // Update count
            const totalCount = suggestionsList.children.length;
            const countElement = document.getElementById('suggestionsCount');
            
            // Save current suggestions to sessionStorage
            const currentSuggestions = Array.from(suggestionsList.children).map(card => {
                const domain = card.querySelector('.suggestion-domain').textContent;
                const priceText = card.querySelector('.suggestion-price').textContent;
                const price = parseFloat(priceText.replace('$', '').replace('/yr', ''));
                return { domain, price };
            });
            sessionStorage.setItem('lastSuggestions', JSON.stringify(currentSuggestions));
            
            if (hasMoreSuggestions) {
                countElement.textContent = `${totalCount} available domain${totalCount !== 1 ? 's' : ''} found (checking more...)`;
                
                // If we have fewer than 10 results and more to load, automatically load more
                if (totalCount < 10 && !isLoadingSuggestions) {
                    console.log('Auto-loading more due to low count:', totalCount);
                    setTimeout(() => loadMoreSuggestions(), 500);
                }
            } else {
                countElement.textContent = `${totalCount} available domain${totalCount !== 1 ? 's' : ''} found`;
            }
        }

        // Add to cart function with AJAX
        function addToCart(domain, price, buttonElement) {
            // Get button reference - either passed or from event
            const button = buttonElement || event.target;
            const originalText = button.innerHTML;
            
            console.log('Adding to cart:', domain, price);
            
            // Disable button temporarily
            button.disabled = true;
            button.innerHTML = 'Adding...';

            // Parse price - remove $ if present
            let priceValue = price;
            if (typeof price === 'string') {
                priceValue = parseFloat(price.replace('$', ''));
            }

            console.log('Sending request with price:', priceValue);

            fetch('{{ url("/cart/add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    domain: domain,
                    price: priceValue
                })
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('Error response:', text);
                        throw new Error(`HTTP error! status: ${response.status}, body: ${text}`);
                    });
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                
                if (data.success) {
                    // Show success notification
                    showCartNotification(data.message || 'Domain added to cart!');
                    
                    // Add domain to cart tracking Set
                    domainsInCart.add(domain);
                    console.log('[addToCart] Added to cart set:', domain);
                    console.log('[addToCart] Updated cart domains:', Array.from(domainsInCart));
                    
                    // Save updated cart domains to sessionStorage so it persists
                    sessionStorage.setItem('cartDomains', JSON.stringify(Array.from(domainsInCart)));
                    
                    // Update ALL buttons for this domain (in status section and suggestions)
                    const allButtons = document.querySelectorAll(`button[data-domain="${domain}"]`);
                    allButtons.forEach(btn => {
                        btn.innerHTML = '✓ Added';
                        btn.style.background = '#10b981';
                        btn.style.borderColor = '#10b981';
                        btn.style.cursor = 'not-allowed';
                        btn.disabled = true;
                        btn.setAttribute('data-in-cart', 'true');
                    });
                    
                    // Also update the main button in status section if it exists and matches
                    const mainButton = button.closest('.status-section') ? button : null;
                    if (mainButton) {
                        mainButton.innerHTML = '✓ Added';
                        mainButton.style.background = '#10b981';
                        mainButton.style.borderColor = '#10b981';
                        mainButton.style.cursor = 'not-allowed';
                        mainButton.disabled = true;
                    }
                    
                    // Update cart footer
                    if (data.cart) {
                        updateCartFooter(data.cart);
                    }
                    
                    // Dispatch event to update header cart badge
                    window.dispatchEvent(new Event('cartUpdated'));
                } else {
                    // Show error message
                    alert(data.message || 'Failed to add domain to cart');
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error message:', error.message);
                alert(`Error: ${error.message}\n\nCheck browser console for details.`);
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }

        // Update cart footer
        function updateCartFooter(cartData) {
            const cartFooter = document.getElementById('cartFooter');
            const cartCount = document.getElementById('cartCount');
            const cartItemsText = document.getElementById('cartItemsText');
            const cartTotal = document.getElementById('cartTotal');

            if (cartData.count > 0) {
                // Show footer
                cartFooter.classList.add('visible');
                
                // Update count
                cartCount.textContent = cartData.count;
                
                // Update items text
                cartItemsText.textContent = cartData.count === 1 ? '1 item' : `${cartData.count} items`;
                
                // Update total with 2 decimal places
                const formattedTotal = parseFloat(cartData.total).toFixed(2);
                cartTotal.textContent = `$${formattedTotal}`;
            } else {
                // Hide footer
                cartFooter.classList.remove('visible');
            }
        }

        // Show cart notification
        function showCartNotification(message) {
            const notification = document.getElementById('cartNotification');
            const notificationText = notification.querySelector('.cart-notification-text');
            
            notificationText.textContent = message;
            notification.classList.add('show');
            
            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // Load cart summary on page load - DISABLED so cart footer only shows when adding items
        // function loadCartSummary() {
        //     fetch('{{ url("/cart/summary") }}')
        //         .then(response => response.json())
        //         .then(data => {
        //             updateCartFooter(data);
        //         })
        //         .catch(error => {
        //             console.error('Error loading cart summary:', error);
        //         });
        // }

        // Load cart summary when page loads - DISABLED
        // document.addEventListener('DOMContentLoaded', loadCartSummary);


        // Infinite scroll for suggestions
        const suggestionsListContainer = document.querySelector('.suggestions-list-container');
        if (suggestionsListContainer) {
            suggestionsListContainer.addEventListener('scroll', () => {
                // Check if scrolled to bottom
                const scrollTop = suggestionsListContainer.scrollTop;
                const scrollHeight = suggestionsListContainer.scrollHeight;
                const clientHeight = suggestionsListContainer.clientHeight;
                
                // Load more when within 50px of bottom
                if (scrollTop + clientHeight >= scrollHeight - 50) {
                    if (hasMoreSuggestions && !isLoadingSuggestions) {
                        loadMoreSuggestions();
                    }
                }
            });
        }

        function showError(message) {
            statusSection.classList.add('visible');
            statusSection.className = 'status-section visible status-error';
            statusBadge.textContent = 'Error';
            statusMessage.textContent = message;
            priceInfo.style.display = 'none';
            suggestionsSection.style.display = 'none';
            whoisCard.classList.remove('visible');
        }

        function cancelAllRequests() {
            // Cancel ongoing domain check
            if (domainCheckAbortController) {
                domainCheckAbortController.abort();
                domainCheckAbortController = null;
            }
            
            // Cancel ongoing suggestions loading
            if (suggestionsAbortController) {
                suggestionsAbortController.abort();
                suggestionsAbortController = null;
            }
            
            // Reset loading states
            isLoadingSuggestions = false;
            hasMoreSuggestions = true;
            suggestionsOffset = 0;
            currentDomain = '';
            
            // Hide loading indicators
            mainLoadingSpinner.classList.remove('active');
            loadingSpinner.classList.remove('active');
            showLoadingIndicator(false);
        }

        function resetUI() {
            statusText.textContent = '';
            statusSection.classList.remove('visible');
            suggestionsSection.style.display = 'none';
            whoisCard.classList.remove('visible');
            suggestionsLoadingText.style.display = 'none';
            
            // Hide WHOIS icon
            if (whoisIconWrapper) {
                whoisIconWrapper.classList.remove('visible');
            }
            
            // Clear suggestions list
            suggestionsList.innerHTML = '';
            addedDomains.clear();
            
            // Remove loading indicator if exists
            const existingIndicator = document.getElementById('loadingIndicator');
            if (existingIndicator) {
                existingIndicator.remove();
            }
            
            // Hide all loading spinners
            mainLoadingSpinner.classList.remove('active');
            loadingSpinner.classList.remove('active');
        }

        // Auto-search if domain parameter exists in URL (from homepage)
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const domainFromUrl = urlParams.get('domain_name');
            
            if (domainFromUrl && domainFromUrl.trim() !== '') {
                // Set the input value
                domainInput.value = domainFromUrl.trim();
                
                // Trigger search automatically after a small delay to ensure DOM is ready
                setTimeout(() => {
                    console.log('Auto-searching for domain from URL:', domainFromUrl);
                    checkDomain(domainFromUrl.trim());
                }, 100);
            }
        });

        // Navigation is now handled by Laravel routes
        // Sections are shown/hidden based on $section variable from controller

        // Name Generator
        const generateBtn = document.getElementById('generateBtn');
        const generatorKeyword = document.getElementById('generatorKeyword');
        const generatedNames = document.getElementById('generatedNames');

        // Rest of name generator code...

        // ===== PRICING TABLE FUNCTIONALITY =====
        
        // Load Pricing from Database
        async function loadPricing() {
            console.log('Loading pricing data...');
            try {
                const response = await fetch('{{ url("/api/domain-pricing") }}');
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Received data:', data);
                
                if (data.success) {
                    renderPricingTable(data.prices);
                    document.getElementById('pricesPagination').textContent = 
                        `Showing ${data.total} domain extensions`;
                } else {
                    throw new Error('API returned success: false');
                }
            } catch (error) {
                console.error('Error loading prices:', error);
                document.getElementById('pricingTableBody').innerHTML = `
                    <tr>
                        <td colspan="4" style="text-align: center; color: #ef4444; padding: 40px;">
                            Error loading prices. Please try again later.
                        </td>
                    </tr>
                `;
            }
        }

        function renderPricingTable(pricesByCategory) {
            const tbody = document.getElementById('pricingTableBody');
            let html = '';
            
            // Order categories: popular, premium, new_gtld, country
            const categoryOrder = ['popular', 'premium', 'new_gtld', 'country'];
            
            categoryOrder.forEach(category => {
                if (pricesByCategory[category] && pricesByCategory[category].length > 0) {
                    pricesByCategory[category].forEach(price => {
                        html += `
                            <tr>
                                <td>.${price.tld}</td>
                                <td><span data-price-usd="${parseFloat(price.registration_price).toFixed(2)}"></span>/yr</td>
                                <td><span data-price-usd="${parseFloat(price.renewal_price).toFixed(2)}"></span>/yr</td>
                                <td>${price.icann_fee > 0 ? '<span data-price-usd="' + parseFloat(price.icann_fee).toFixed(2) + '"></span>' : 'N/A'}</td>
                            </tr>
                        `;
                    });
                }
            });
            
            tbody.innerHTML = html || '<tr><td colspan="4" style="text-align: center;">No prices available</td></tr>';
        }

        // Price search functionality
        const priceSearchInput = document.getElementById('priceSearchInput');
        const priceSearchBtn = document.getElementById('priceSearchBtn');
        
        if (priceSearchInput && priceSearchBtn) {
            function searchPrices() {
                const searchTerm = priceSearchInput.value.toLowerCase();
                const rows = document.querySelectorAll('#pricingTableBody tr');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const tld = row.cells[0]?.textContent.toLowerCase();
                    if (tld && tld.includes(searchTerm)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                document.getElementById('pricesPagination').textContent = 
                    `Showing ${visibleCount} of ${rows.length} extensions`;
            }
            
            priceSearchBtn.addEventListener('click', searchPrices);
            priceSearchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    searchPrices();
                } else {
                    // Real-time search
                    searchPrices();
                }
            });
        }

        // Load pricing on page load
        window.addEventListener('DOMContentLoaded', function() {
            loadPricing();
        });



        const prefixes = ['get', 'try', 'go', 'my', 'the', 'use', 'your', 'best', 'top', 'quick'];
        const suffixes = ['hub', 'zone', 'spot', 'place', 'world', 'base', 'site', 'box', 'app', 'cloud'];
        const modifiers = ['smart', 'fast', 'easy', 'pro', 'plus', 'max', 'super', 'mega', 'ultra', 'prime'];

        generateBtn.addEventListener('click', async () => {
            const keyword = generatorKeyword.value.trim().toLowerCase();
            if (!keyword) {
                alert('Please enter a keyword');
                return;
            }

            // Generate random name combinations
            const names = [];
            
            // Type 1: prefix + keyword
            names.push(`${prefixes[Math.floor(Math.random() * prefixes.length)]}${keyword}`);
            
            // Type 2: keyword + suffix
            names.push(`${keyword}${suffixes[Math.floor(Math.random() * suffixes.length)]}`);
            
            // Type 3: modifier + keyword
            names.push(`${modifiers[Math.floor(Math.random() * modifiers.length)]}${keyword}`);
            
            // Type 4: keyword + modifier
            names.push(`${keyword}${modifiers[Math.floor(Math.random() * modifiers.length)]}`);
            
            // Type 5: prefix + keyword + suffix
            names.push(`${prefixes[Math.floor(Math.random() * prefixes.length)]}${keyword}${suffixes[Math.floor(Math.random() * suffixes.length)]}`);
            
            // Type 6: keyword only
            names.push(keyword);

            // Display generated names
            generatedNames.innerHTML = '';
            
            for (const name of names) {
                const domainName = `${name}.com`;
                
                // Create card immediately
                const card = document.createElement('div');
                card.className = 'generated-name-card';
                card.innerHTML = `
                    <div class="generated-name">${domainName}</div>
                    <div class="name-availability">Checking...</div>
                    <button class="btn-select" disabled>Checking...</button>
                `;
                generatedNames.appendChild(card);
                
                // Check availability
                try {
                    const response = await fetch('{{ route("api.domain.check") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ domain_name: domainName })
                    });
                    
                    const data = await response.json();
                    
                    const availStatus = card.querySelector('.name-availability');
                    const btnSelect = card.querySelector('.btn-select');
                    
                    if (data.available) {
                        availStatus.textContent = '✓ Available';
                        availStatus.className = 'name-availability available';
                        btnSelect.textContent = `Add to Cart - ${data.price}`;
                        btnSelect.disabled = false;
                        btnSelect.onclick = () => addToCart(domainName, data.price);
                    } else {
                        availStatus.textContent = '✕ Taken';
                        availStatus.className = 'name-availability taken';
                        btnSelect.textContent = 'Not Available';
                        btnSelect.disabled = true;
                    }
                } catch (error) {
                    const availStatus = card.querySelector('.name-availability');
                    availStatus.textContent = 'Error checking';
                    availStatus.style.color = '#718096';
                }
            }
        });

        // Price List Select buttons
        document.querySelectorAll('.pricing-category .btn-select').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const card = e.target.closest('.price-card');
                const tldName = card.querySelector('.tld-name').textContent;
                const price = card.querySelector('.price').textContent.split('/')[0];
                
                // Switch to domain search and populate
                document.querySelector('[data-section="domain-search"]').click();
                setTimeout(() => {
                    domainInput.value = `example${tldName}`;
                    domainInput.focus();
                }, 100);
            });
        });
    </script>

    <!-- Cart Sticky Footer -->
    <div id="cartFooter" class="cart-sticky-footer">
        <div class="cart-footer-content">
            <div class="cart-info">
                <div class="cart-icon-wrapper">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="cart-badge" id="cartCount">0</span>
                </div>
                <div class="cart-details">
                    <span class="cart-items-text" id="cartItemsText">No items</span>
                    <span class="cart-total" id="cartTotal">$0.00</span>
                </div>
            </div>
            <div class="cart-actions">
                <a href="{{ url('/view-item') }}" class="btn-view-cart">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    View Item
                </a>
                <a href="{{ url('/cart') }}" class="btn-checkout">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Checkout
                </a>
            </div>
        </div>
    </div>

    <!-- Cart Notification -->
    <div id="cartNotification" class="cart-notification">
        <svg class="cart-notification-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span class="cart-notification-text">Domain added to cart!</span>
    </div>

    @include('components.footer')
</body>
</html>
