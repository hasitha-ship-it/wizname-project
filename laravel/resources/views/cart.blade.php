<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - WizName</title>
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
            padding: 0;
            margin: 0;
            color: #2d3748;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 800;
            color: #2d3748;
            margin: 0;
        }

        .btn-remove-all {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-remove-all:hover {
            background: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-checkout {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 24px;
            background: #ffa41f;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-checkout:hover {
            background: #ff9000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.4);
        }

        .btn-continue-shopping {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 24px;
            background: white;
            color: #2d3748;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-continue-shopping:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
        }

        /* Cart Items Section */
        .cart-items-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .cart-item {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .item-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .item-title-section {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .domain-icon {
            width: 48px;
            height: 48px;
            background: #fff5e6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffa41f;
            font-size: 20px;
        }

        .item-title-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .item-domain-name {
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
        }

        .item-badge {
            display: inline-block;
            background: #d4f4dd;
            color: #0d9488;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-remove-item {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 8px;
            transition: color 0.2s;
        }

        .btn-remove-item:hover {
            color: #ff6b6b;
        }

        .item-pricing {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
            gap: 30px;
        }

        .pricing-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .extension-info {
            font-size: 15px;
            color: #64748b;
            line-height: 1.5;
        }

        .registration-period {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .period-label {
            font-size: 15px;
            color: #64748b;
            font-weight: 600;
        }

        /* Custom Collapsible Dropdown - Minimalistic */
        .period-selector {
            width: 100%;
            max-width: 350px;
        }

        .period-current {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .period-current:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .period-current-text {
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
        }

        .period-arrow {
            width: 16px;
            height: 16px;
            transition: transform 0.2s;
        }

        .period-arrow.open {
            transform: rotate(180deg);
        }

        .period-options {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            margin-top: 6px;
            border-radius: 8px;
            background: white;
            border: 1px solid #e2e8f0;
        }

        .period-options.open {
            max-height: 400px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .period-option {
            padding: 10px 16px;
            cursor: pointer;
            transition: all 0.15s;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .period-option:last-child {
            border-bottom: none;
        }

        .period-option:hover {
            background: #f8fafc;
        }

        .period-option.active {
            background: #fff5e6;
            border-left: 2px solid #ffa41f;
        }

        .period-option-text {
            font-size: 14px;
            font-weight: 500;
            color: #2d3748;
        }

        .period-option.active .period-option-text {
            color: #ffa41f;
            font-weight: 600;
        }

        .period-option-badge {
            font-size: 11px;
            color: #0d9488;
            font-weight: 600;
            background: #d4f4dd;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .period-select {
            display: none;
        }

        .renewal-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 12px;
            background: #f8fafc;
            /* border-radius: 6px;
            border-left: 3px solid #ffa41f; */
        }

        .renewal-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .renewal-label {
            color: #64748b;
            font-size: 15px;
        }

        .renewal-value {
            font-weight: 600;
            color: #2d3748;
            font-size: 15px;
        }

        .renewal-price {
            color: #ffa41f;
            font-weight: 700;
            font-size: 16px;
        }

        .pricing-right {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 220px;
            padding: 16px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .price-label {
            color: #64748b;
            font-weight: 500;
        }

        .price-value {
            font-weight: 700;
            color: #2d3748;
        }

        .price-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 8px 0;
        }

        .subtotal-row {
            display: flex;
            justify-content: space-between;
            font-size: 15px;
            padding-top: 8px;
        }

        .subtotal-label {
            color: #2d3748;
            font-weight: 600;
        }

        .subtotal-value {
            font-size: 18px;
            font-weight: 800;
            color: #ffa41f;
        }

        /* Hosting Add-ons */
        .hosting-addons {
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
        }

        .addons-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            border: none;
            color: #64748b;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            padding: 8px 0;
            transition: color 0.2s;
            margin-bottom: 12px;
        }

        .addons-toggle:hover {
            color: #2d3748;
        }

        .toggle-icon {
            transition: transform 0.3s;
        }

        .toggle-icon.expanded {
            transform: rotate(180deg);
        }

        .addons-content {
            display: none;
            gap: 12px;
            flex-direction: row;
        }

        .addons-content.show {
            display: flex;
        }

        .hosting-option {
            display:flex;
            justify-content: space-around;
            flex-direction: row;
            flex: 1;
            padding: 20px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .hosting-option:hover {
            border-color: #ffa41f;
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.15);
            transform: translateY(-2px);
        }

        .hosting-icon {
            width: 40px;
            height: 40px;
            margin-bottom: 8px;
            color: #ffa41f;
        }

        .hosting-type {
            font-size: 14px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 4px;
            align-self: center;
        }

        .hosting-price {
            font-size: 16px;
            font-weight: 700;
            color: #ffa41f;
            align-self: center;
        }

        /* Hosting Popup Modal */
        .hosting-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .hosting-modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 32px;
            max-width: 1030px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease-out;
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

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 800;
            color: #2d3748;
        }

        .btn-close-modal {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 8px;
            transition: color 0.2s;
        }

        .btn-close-modal:hover {
            color: #2d3748;
        }

        .hosting-plans {
            display: flex;
            flex-direction: row;
            gap: 20px;
            justify-content: center;
        }

        .hosting-plan {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            width: 338px;
        }

        .hosting-plan:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        /* Shared hosting plans - Blue gradient style (matching dedicated) */
        .hosting-plan.plan-shared {
            border-color: #003155;
            background: linear-gradient(135deg, #e6f0f5 0%, #ffffff 100%);
        }

        .hosting-plan.plan-shared:hover {
            box-shadow: 0 8px 20px rgba(0, 49, 85, 0.3);
            border-color: #003155;
        }

        .hosting-plan.plan-shared .plan-icon {
            color: #003155;
        }

        .hosting-plan.plan-shared .plan-price {
            color: #003155;
        }

        .hosting-plan.plan-shared .btn-select-plan {
            background: #003155;
        }

        .hosting-plan.plan-shared .btn-select-plan:hover {
            background: #002244;
        }

        /* Dedicated hosting plans - White with Blue border, Blue button */
        .hosting-plan.plan-dedicated {
            border-color: #003155;
            background: white;
        }

        .hosting-plan.plan-dedicated:hover {
            box-shadow: 0 8px 20px rgba(0, 49, 85, 0.3);
            border-color: #003155;
        }

        .hosting-plan.plan-dedicated .plan-icon {
            color: #003155;
        }

        .hosting-plan.plan-dedicated .plan-price {
            color: #003155;
        }

        .hosting-plan.plan-dedicated .btn-select-plan {
            background: #003155;
        }

        .hosting-plan.plan-dedicated .btn-select-plan:hover {
            background: #002244;
        }

        .hosting-plan.selected {
            border-color: #ffa41f;
            background: #fff5e6;
        }

        .plan-icon {
            width: 50px;
            height: 50px;
            margin: 0 auto 16px;
            color: #ffa41f;
            margin-bottom: 12px;
        }

        .plan-name {
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }

        .billing-period-select {
            width: 100%;
            padding: 8px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 12px;
        }

        .billing-period-select:focus {
            outline: none;
            border-color: #ffa41f;
            box-shadow: 0 0 0 3px rgba(255, 164, 31, 0.1);
        }

        .plan-price {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .plan-period {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 16px;
        }

        .plan-features {
            list-style: none;
            padding: 0;
            margin: 16px 0;
            text-align: left;
        }

        .plan-feature {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 0;
            font-size: 13px;
            color: #64748b;
        }

        .feature-icon {
            width: 16px;
            height: 16px;
            color: #10b981;
            flex-shrink: 0;
        }

        .btn-select-plan {
            width: 100%;
            padding: 10px 20px;
            background: #ffa41f;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-select-plan:hover {
            background: #e69619;
        }

        /* Dedicated Server Table */
        .dedicated-table-container {
            width: 100%;
            overflow-x: auto;
        }

        .dedicated-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .dedicated-table thead {
            background: linear-gradient(135deg, #003155 0%, #002244 100%);
            color: white;
        }

        .dedicated-table th {
            padding: 16px 12px;
            text-align: left;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 2px solid #003155;
        }

        .dedicated-table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.2s;
        }

        .dedicated-table tbody tr:hover {
            background: #f8fafc;
        }

        .dedicated-table td {
            padding: 16px 12px;
            font-size: 14px;
            color: #2d3748;
        }

        .dedicated-table .server-name {
            font-weight: 600;
            color: #003155;
        }

        .dedicated-table .price-cell {
            font-weight: 700;
            color: #003155;
            font-size: 16px;
        }

        .table-billing-select {
            padding: 8px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #2d3748;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .table-billing-select:focus {
            outline: none;
            border-color: #003155;
            box-shadow: 0 0 0 3px rgba(0, 49, 85, 0.1);
        }

        .btn-add-server {
            padding: 8px 24px;
            background: #00bcd4;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-add-server:hover {
            background: #0097a7;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.3);
        }

        /* Checkout Button Styles */
        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 164, 31, 0.4) !important;
            background: linear-gradient(135deg, #ff8c00 0%, #ffa41f 100%) !important;
        }

        .checkout-btn:active {
            transform: translateY(0px);
            box-shadow: 0 2px 10px rgba(255, 164, 31, 0.3) !important;
        }

        @media (max-width: 768px) {
            .hosting-plans {
                grid-template-columns: 1fr;
            }

            .period-options {
                grid-template-columns: repeat(3, 1fr);
            }

            .dedicated-table {
                font-size: 12px;
            }

            .dedicated-table th,
            .dedicated-table td {
                padding: 10px 8px;
            }
        }

        /* Order Summary Sidebar */
        .order-summary {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            height: fit-content;
            position: sticky;
            top: 20px;
            width: 415px;

        }

        .summary-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 18px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
        }

        .summary-icon {
            color: #ffa41f;
        }

        .summary-items {
            margin-bottom: 20px;
        }

        .summary-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .summary-header-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .summary-label {
            color: #64748b;
        }

        .summary-value {
            font-weight: 600;
            color: #2d3748;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 2px solid #e2e8f0;
            margin-top: 16px;
        }

        .total-label {
            font-size: 16px;
            font-weight: 700;
            color: #2d3748;
        }

        .total-value {
            font-size: 24px;
            font-weight: 800;
            color: #ffa41f;
        }

        .summary-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 16px 0;
        }

        /* Coupon Section */
        .coupon-section {
            margin: 16px 0;
        }

        .coupon-header {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 12px;
        }

        .coupon-header svg {
            color: #ffa41f;
        }

        .coupon-input-group {
            display: flex;
            gap: 8px;
        }

        .coupon-input {
            flex: 1;
            padding: 10px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            text-transform: uppercase;
        }

        .coupon-input:focus {
            outline: none;
            border-color: #ffa41f;
            box-shadow: 0 0 0 3px rgba(255, 164, 31, 0.1);
        }

        .btn-apply-coupon {
            padding: 10px 20px;
            background: #ffa41f;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-apply-coupon:hover {
            background: #e69619;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
        }

        .btn-apply-coupon:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .coupon-message {
            margin-top: 8px;
            font-size: 13px;
            padding: 8px 12px;
            border-radius: 6px;
            display: none;
        }

        .coupon-message.success {
            display: block;
            background: #f0fdf4;
            color: #059669;
            border-left: 3px solid #10b981;
        }

        .coupon-message.error {
            display: block;
            background: #fef2f2;
            color: #dc2626;
            border-left: 3px solid #ef4444;
        }

        .summary-note {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 12px;
            line-height: 1.5;
        }

        .btn-checkout {
            width: 100%;
            background: #ffa41f;
            color: white;
            border: none;
            padding: 16px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-checkout:hover {
            background: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.3);
        }

        .btn-continue {
            width: 100%;
            background: transparent;
            color: #ffa41f;
            border: none;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-continue:hover {
            color: #e69619;
        }

        .secure-checkout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 16px;
            font-size: 12px;
            color: #94a3b8;
        }

        /* Empty Cart */
        .empty-cart {
            background: white;
            border-radius: 12px;
            padding: 60px 20px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .empty-cart-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            color: #cbd5e0;
        }

        .empty-cart-text {
            font-size: 18px;
            color: #718096;
            margin-bottom: 20px;
        }

        .btn-start-shopping {
            background: #ffa41f;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-start-shopping:hover {
            background: #e69619;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 164, 31, 0.4);
        }

        @media (max-width: 968px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }

            .hosting-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @include('components.header')
    
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">🛒 Your Shopping Cart</h1>
            <div style="display: flex; gap: 12px;">
                <a href="{{ url('/domain-check') }}" class="btn-continue-shopping">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Continue Shopping
                </a>
                <button class="btn-remove-all" onclick="clearCart()">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Clear All
                </button>
            </div>
        </div>

        @if($count > 0)
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items-section">
                    @foreach($cartItems as $item)
                        <div class="cart-item" data-id="{{ $item->id }}" data-hosting-price="{{ ($item->hosting_price ?? 0) * 12 }}">
                            <div class="item-header">
                                <div class="item-title-section">
                                    <div class="domain-icon">🌐</div>
                                    <div class="item-title-info">
                                        <div class="item-domain-name">{{ $item->domain }}</div>
                                        
                                    </div>
                                </div>
                                <button class="btn-remove-item" onclick="removeItem({{ $item->id }})">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>

                            <div class="item-pricing">
                                <div class="pricing-left">
                                    <p class="extension-info">
                                        Register your {{ $item->tld }} domain for multiple years to secure your online presence and save on renewal costs.
                                    </p>

                                    <div class="registration-period">
                                        <label class="period-label">Registration Period</label>
                                        @php
                                            // Fetch current prices for JavaScript
                                            $tldForJS = substr($item->tld, 1);
                                            $pricesForJS = \App\Models\DomainPrice::where('tld', $tldForJS)->first();
                                            $regPriceJS = $pricesForJS ? $pricesForJS->registration_price : $item->price;
                                            $renPriceJS = $pricesForJS ? $pricesForJS->renewal_price : $item->renewal_price;
                                        @endphp
                                        
                                        <!-- Custom Collapsible Dropdown -->
                                        <div class="period-selector" data-cart-id="{{ $item->id }}">
                                            <div class="period-current" onclick="togglePeriodOptions({{ $item->id }})">
                                                <span class="period-current-text">
                                                    <span class="current-years">{{ $item->registration_years ?? 1 }}</span> {{ ($item->registration_years ?? 1) == 1 ? 'Year' : 'Years' }}
                                                </span>
                                                <svg class="period-arrow" viewBox="0 0 24 24" fill="none" stroke="#ffa41f" stroke-width="3">
                                                    <path d="M6 9l6 6 6-6"></path>
                                                </svg>
                                            </div>
                                            
                                            <div class="period-options" id="periodOptions{{ $item->id }}">
                                                @foreach([1, 2, 3, 5, 10] as $year)
                                                    <div class="period-option {{ ($item->registration_years ?? 1) == $year ? 'active' : '' }}" 
                                                         onclick="selectPeriodCart({{ $item->id }}, {{ $year }}, {{ $regPriceJS }}, {{ $renPriceJS }})">
                                                        <span class="period-option-text">{{ $year }} {{ $year == 1 ? 'Year' : 'Years' }}</span>
                                                        @if($year > 1)
                                                            <span class="period-option-badge">Save More!</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Hidden select -->
                                        <select class="period-select" id="periodSelect{{ $item->id }}" data-item-id="{{ $item->id }}">
                                            <option value="1" {{ ($item->registration_years ?? 1) == 1 ? 'selected' : '' }}>1 Year</option>
                                            <option value="2" {{ ($item->registration_years ?? 1) == 2 ? 'selected' : '' }}>2 Years</option>
                                            <option value="3" {{ ($item->registration_years ?? 1) == 3 ? 'selected' : '' }}>3 Years</option>
                                            <option value="5" {{ ($item->registration_years ?? 1) == 5 ? 'selected' : '' }}>5 Years</option>
                                            <option value="10" {{ ($item->registration_years ?? 1) == 10 ? 'selected' : '' }}>10 Years</option>
                                        </select>
                                    </div>

                                    <div class="renewal-info" id="renewal-{{ $item->id }}">
                                        <div class="renewal-row">
                                            <span class="renewal-label">Renewal Date:</span>
                                            <span class="renewal-value" id="renewal-date-{{ $item->id }}">{{ date('M d, Y', strtotime('+' . ($item->registration_years ?? 1) . ' year')) }}</span>
                                        </div>
                                        <div class="renewal-row">
                                            <span class="renewal-label">Renewal Price:</span>
                                            <span class="renewal-price" id="renewal-price-{{ $item->id }}">${{ number_format($item->price, 2) }}/year</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="pricing-right">
                                    @php
                                        $years = $item->registration_years ?? 1;
                                        
                                        // Fetch current prices from domain_prices table
                                        $tldWithoutDot = substr($item->tld, 1);
                                        $currentPrices = \App\Models\DomainPrice::where('tld', $tldWithoutDot)->first();
                                        
                                        // Use current prices from DB (fallback to stored if not found)
                                        $registrationPrice = $currentPrices ? $currentPrices->registration_price : $item->price;
                                        $renewalPrice = $currentPrices ? $currentPrices->renewal_price : $item->renewal_price;
                                        
                                        // Calculate using current registration + renewal pricing
                                        if ($years == 1) {
                                            $basePrice = $registrationPrice;
                                        } else {
                                            $basePrice = $registrationPrice + (($years - 1) * $renewalPrice);
                                        }
                                        $icannFee = 0.18 * $years;
                                    @endphp
                                    <div class="price-row">
                                        <span class="price-label">Domain ({{ $years }} {{ $years == 1 ? 'year' : 'years' }})</span>
                                        <span class="price-value">${{ number_format($basePrice, 2) }}</span>
                                    </div>
                                    <div class="price-row">
                                        <span class="price-label">ICANN Fee</span>
                                        <span class="price-value">${{ number_format($icannFee, 2) }}</span>
                                    </div>
                                    @if($item->discount_amount && $item->discount_amount > 0)
                                    <div class="price-row" style="color: #10b981;">
                                        <span class="price-label">Discount</span>
                                        <span class="price-value">-${{ number_format($item->discount_amount, 2) }}</span>
                                    </div>
                                    @endif
                                    <div class="price-divider"></div>
                                    <div class="subtotal-row">
                                        <span class="subtotal-label">Subtotal</span>
                                        <span class="subtotal-value" data-subtotal="{{ $item->id }}">
                                            @php
                                                $itemSubtotal = $basePrice + $icannFee - ($item->discount_amount ?? 0) + ($item->hosting_price ? $item->hosting_price * 12 : 0);
                                            @endphp
                                            ${{ number_format($itemSubtotal, 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Hosting Add-ons -->
                            <div class="hosting-addons">
                                <button class="addons-toggle" onclick="toggleAddons({{ $item->id }})">
                                    <svg class="toggle-icon" id="toggle-icon-{{ $item->id }}" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                    </svg>
                                    Hosting Add-ons
                                </button>
                                <div class="addons-content" id="addons-{{ $item->id }}">
                                    <!-- Shared Hosting Card -->
                                    <div class="hosting-option" onclick="openHostingModal({{ $item->id }}, 'shared')">
                                        <svg class="hosting-icon" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                                            <polyline points="9 22 9 12 15 12 15 22" fill="none" stroke="white" stroke-width="2"></polyline>
                                        </svg>
                                        <div class="hosting-type">Shared Hosting</div>
                                        <div class="hosting-price">From $5.99/mo</div>
                                    </div>
                                    <!-- Dedicated Hosting Card -->
                                    <div class="hosting-option" onclick="openHostingModal({{ $item->id }}, 'dedicated')">
                                        <svg class="hosting-icon" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"></path>
                                        </svg>
                                        <div class="hosting-type">Dedicated Hosting</div>
                                        <div class="hosting-price">From $99.99/mo</div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($item->hosting_plan)
                            <!-- Show saved hosting -->
                            <div class="hosting-selected-info" style="margin-top: 12px; padding: 12px; background: #f0fdf4; border-left: 3px solid #10b981; border-radius: 6px;" data-hosting-price="{{ $item->hosting_price * 12 }}">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 13px; color: #059669; font-weight: 600; margin-bottom: 4px;">
                                            <svg style="width: 14px; height: 14px; display: inline-block; margin-right: 4px;" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Hosting Added
                                        </div>
                                        <div class="hosting-plan-name" style="font-size: 14px; color: #2d3748; font-weight: 600;">{{ $item->hosting_plan }}</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 16px; font-weight: 700; color: #10b981;">${{ number_format($item->hosting_price, 2) }}/mo</div>
                                        <button onclick="removeHosting({{ $item->id }})" style="font-size: 12px; color: #ef4444; background: none; border: none; cursor: pointer; text-decoration: underline; margin-top: 4px;">Remove</button>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="summary-title">
                        <svg class="summary-icon" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        Order Summary
                    </div>

                    <div class="summary-items">
                        <div class="summary-header">
                            <span class="summary-header-label">Items in Cart</span>
                            <span class="summary-header-label" id="cart-count">{{ $count }}</span>
                        </div>

                        <div class="summary-row">
                        <span class="summary-label">Domain Registration</span>
                        <span class="summary-value" id="domain-total">${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">ICANN Fees</span>
                        <span class="summary-value" id="icann-total">${{ number_format($count * 0.18, 2) }}</span>
                    </div>

                    @php
                        $totalHosting = $cartItems->sum(function($item) {
                            return ($item->hosting_price ?? 0) * 12;
                        });
                        $hasHosting = $totalHosting > 0;
                    @endphp
                    <div class="summary-row" id="hosting-row" style="display: {{ $hasHosting ? 'flex' : 'none' }};">
                        <span class="summary-label" id="hosting-label">Hosting</span>
                        <span class="summary-value" id="hosting-total">${{ number_format($totalHosting, 2) }}</span>
                    </div>

                    <!-- Discount Row - moved above divider -->
                    @php
                        $totalDiscount = $cartItems->sum('discount_amount');
                    @endphp
                    @if($totalDiscount > 0)
                    <div class="summary-row" id="discount-row" style="color: #10b981;">
                        <span class="summary-label">Promo Discount</span>
                        <span class="summary-value" id="discount-total">-${{ number_format($totalDiscount, 2) }}</span>
                    </div>
                    @else
                    <div class="summary-row" id="discount-row" style="display: none; color: #10b981;">
                        <span class="summary-label">Promo Discount</span>
                        <span class="summary-value" id="discount-total">-$0.00</span>
                    </div>
                    @endif

                    <div class="summary-divider"></div>

                    <!-- Promo Code Section -->
                    @auth
                    <div class="coupon-section">
                        <div class="coupon-header">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 10h1a1 1 0 100-2H9a1 1 0 100 2zm0 2a1 1 0 100 2h1a1 1 0 100-2H9zm4-4h1a1 1 0 100-2h-1a1 1 0 100 2zm0 4a1 1 0 100 2h1a1 1 0 100-2h-1zm4-4h1a1 1 0 100-2h-1a1 1 0 100 2zm0 4a1 1 0 100 2h1a1 1 0 100-2h-1zM5 8a1 1 0 011-1h1a1 1 0 110 2H6a1 1 0 01-1-1zm0 4a1 1 0 011-1h1a1 1 0 110 2H6a1 1 0 01-1-1zm0 4a1 1 0 011-1h1a1 1 0 110 2H6a1 1 0 01-1-1z"></path>
                            </svg>
                            <span>Have a promo code?</span>
                        </div>
                        <div class="coupon-input-group" id="promoInputGroup"{{ $totalDiscount > 0 ? ' style=display:none;' : '' }}>
                            <input type="text" class="coupon-input" id="promoCode" placeholder="Enter promo code">
                            <button class="btn-apply-coupon" id="applyPromoBtn" onclick="applyPromoCode()">
                                <span id="applyBtnText">Apply</span>
                                <svg id="applyBtnSpinner" style="display: none; width: 16px; height: 16px; animation: spin 1s linear infinite;" fill="none" viewBox="0 0 24 24">
                                    <circle style="opacity: 0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path style="opacity: 0.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="coupon-message" id="promoMessage"></div>
                        
                        <!-- Applied Promo Code Display -->
                        <div id="appliedPromo" style="display: {{ $totalDiscount > 0 ? 'block' : 'none' }}; margin-top: 12px; padding: 16px; background: rgba(16, 185, 129, 0.1); border-radius: 8px; border: 1px dashed rgb(24 208 147);">  
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="20" height="20" fill="#10b981" viewBox="0 0 24 24">
                                        <path d="M9 10h1a1 1 0 100-2H9a1 1 0 100 2z"></path>
                                    </svg>
                                    <div>
                                        <div style="font-size: 13px; color: #059669; font-weight: 600;">
                                            Code Applied: 
                                            <span style="font-family: monospace; background: white; padding: 2px 8px; border-radius: 4px;">
                                                @if($totalDiscount > 0 && $cartItems->first()->promo_code_id)
                                                    {{ $cartItems->first()->promoCode->code ?? '' }}
                                                @endif
                                            </span>
                                        </div>
                                        <div style="font-size: 12px; color: #059669; margin-top: 2px;">
                                            You saved ${{ number_format($totalDiscount, 2) }}!
                                        </div>
                                    </div>
                                </div>
                                <button onclick="removePromoCode()" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 12px; font-weight: 600; padding: 4px 8px; border-radius: 4px; transition: all 0.2s;">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- Guest Promo Code - Login Required -->
                    <div class="coupon-section" style="background: #fef3c7; border: 2px dashed #fbbf24; padding: 16px; border-radius: 12px; text-align: center;">
                        <svg width="32" height="32" fill="none" stroke="#d97706" viewBox="0 0 24 24" style="margin: 0 auto 8px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <p style="font-size: 14px; font-weight: 600; color: #92400e; margin-bottom: 8px;">Have a promo code?</p>
                        <p style="font-size: 13px; color: #b45309; margin-bottom: 12px;">Login to apply discount codes</p>
                        <a href="{{ route('login') }}?redirect={{ urlencode(route('cart')) }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; background: #fbbf24; color: #78350f; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 13px;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            Login to Apply Code
                        </a>
                    </div>
                    @endauth

                    <div class="summary-divider"></div>

                    <div class="summary-total">
                        <span class="total-label">Total</span>
                        <span class="total-value" id="grand-total">${{ number_format($total + ($count * 0.18) - $totalDiscount, 2) }}</span>
                    </div>

                    <p class="summary-note">* Prices shown include ICANN fees. Additional taxes may apply at checkout.</p>

                    @guest
                    <!-- Guest Checkout Button -->
                    <a href="{{ route('login') }}?redirect={{ urlencode(route('checkout')) }}" class="checkout-btn" style="display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; padding: 16px 24px; background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255, 164, 31, 0.3); margin-bottom: 12px; margin-top: 12px; text-decoration: none;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Proceed to Checkout
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <p style="text-align: center; font-size: 13px; color: #718096; margin-top: 12px;">
                        You'll need to <a href="{{ route('login') }}?redirect={{ urlencode(route('checkout')) }}" style="color: #ffa41f; text-decoration: none; font-weight: 600;">login</a> or 
                        <a href="{{ route('register') }}?redirect={{ urlencode(route('checkout')) }}" style="color: #ffa41f; text-decoration: none; font-weight: 600;">create an account</a> to complete your purchase
                    </p>
                    @endguest

                    <!-- Checkout Button - Only for logged-in users -->
                    @auth
                    <button onclick="proceedToCheckout()" class="checkout-btn" style="display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; padding: 16px 24px; background: linear-gradient(135deg, #ffa41f 0%, #ff8c00 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255, 164, 31, 0.3); margin-bottom: 12px;margin-top: 12px;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Proceed to Checkout
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                    @endauth
                </div>
            </div>
        @else
            <div class="empty-cart">
                <svg class="empty-cart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <div class="empty-cart-text">Your cart is empty</div>
                <a href="{{ url('/domain-check') }}" class="btn-start-shopping">Start Domain Search</a>
            </div>
        @endif
    </div>

    <!-- Hosting Plans Modal -->
    <div class="hosting-modal" id="hostingModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modalTitle">Choose Your Hosting Plan</h2>
                <button class="btn-close-modal" onclick="closeHostingModal()">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="hosting-plans" id="hostingPlansContainer">
                <!-- Plans will be dynamically inserted here -->
            </div>
        </div>
    </div>

    <script>
        let currentItemId = null;
        let currentHostingType = null;

        // Hosting plans data - loaded from database
        let hostingPlans = {
            shared: [],
            dedicated: []
        };

        // Load hosting plans from database
        async function loadHostingPlans() {
            try {
                // Load shared plans
                const sharedResponse = await fetch('{{ url('/api/hosting-plans/shared') }}');
                const sharedData = await sharedResponse.json();
                
                // Transform shared plans to match expected format
                hostingPlans.shared = sharedData.map(plan => {
                    const features = [];
                    if (plan.ssd_storage) features.push(plan.ssd_storage);
                    if (plan.bandwidth) features.push(plan.bandwidth);
                    if (plan.websites) features.push(plan.websites);
                    if (plan.free_ssl) features.push('Free SSL Certificate');
                    if (plan.daily_backup) features.push('Daily Backups');
                    if (plan.priority_support) features.push('Priority Support');
                    
                    return {
                        name: plan.name,
                        price: parseFloat(plan.monthly_price),
                        icon: '<path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path><polyline points="9 22 9 12 15 12 15 22" fill="none" stroke="white" stroke-width="2"></polyline>',
                        features: features
                    };
                });
                
                // Load dedicated plans
                const dedicatedResponse = await fetch('{{ url('/api/hosting-plans/dedicated') }}');
                const dedicatedData = await dedicatedResponse.json();
                
                hostingPlans.dedicated = dedicatedData.map(plan => ({
                    name: plan.name,
                    ram: plan.ram,
                    storage: plan.storage,
                    bandwidth: plan.bandwidth,
                    price: parseFloat(plan.monthly_price)
                }));
                
                console.log('Hosting plans loaded from database:', hostingPlans);
            } catch (error) {
                console.error('Error loading hosting plans:', error);
                // Fallback to empty arrays if loading fails
                hostingPlans = { shared: [], dedicated: [] };
            }
        }

        // Load plans on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadHostingPlans();
            updateCartTotals();
        });

        // ========== COLLAPSIBLE DROPDOWN FUNCTIONS ==========
        function togglePeriodOptions(cartId) {
            const options = document.getElementById('periodOptions' + cartId);
            const arrow = document.querySelector(`[data-cart-id="${cartId}"] .period-arrow`);
            
            options.classList.toggle('open');
            arrow.classList.toggle('open');
        }

        function selectPeriodCart(cartId, years, regPrice, renPrice) {
            console.log('[Cart] selectPeriodCart called with:', { 
                cartId, 
                years, 
                regPrice, 
                renPrice,
                regPriceType: typeof regPrice,
                renPriceType: typeof renPrice
            });
            
            // Validate and sanitize prices
            regPrice = parseFloat(regPrice) || 0;
            renPrice = parseFloat(renPrice) || 0;
            
            console.log('[Cart] Sanitized prices:', { regPrice, renPrice });
            
            if (regPrice === 0 || renPrice === 0) {
                console.error('[Cart] ERROR: Invalid prices detected! regPrice:', regPrice, 'renPrice:', renPrice);
                // Try to get prices from data attributes as fallback
                const cartItem = document.querySelector(`[data-cart-id="${cartId}"]`);
                if (cartItem) {
                    const fallbackReg = parseFloat(cartItem.getAttribute('data-registration-price')) || 15;
                    const fallbackRen = parseFloat(cartItem.getAttribute('data-renewal-price')) || 15;
                    console.log('[Cart] Using fallback prices from data attributes:', { fallbackReg, fallbackRen });
                    regPrice = fallbackReg;
                    renPrice = fallbackRen;
                }
            }
            
            // Close dropdown
            const options = document.getElementById('periodOptions' + cartId);
            const arrow = document.querySelector(`[data-cart-id="${cartId}"] .period-arrow`);
            if (options) options.classList.remove('open');
            if (arrow) arrow.classList.remove('open');
            
            // Update current display
            const currentYears = document.querySelector(`[data-cart-id="${cartId}"] .current-years`);
            const currentText = document.querySelector(`[data-cart-id="${cartId}"] .period-current-text`);
            if (currentYears) currentYears.textContent = years;
            if (currentText) currentText.innerHTML = `<span class="current-years">${years}</span> ${years == 1 ? 'Year' : 'Years'}`;
            
            // Update active state
            const allOptions = options ? options.querySelectorAll('.period-option') : [];
            allOptions.forEach((opt, index) => {
                opt.classList.remove('active');
            });
            const yearOptions = [1, 2, 3, 5, 10];
            const selectedIndex = yearOptions.indexOf(years);
            if (selectedIndex >= 0 && allOptions[selectedIndex]) {
                allOptions[selectedIndex].classList.add('active');
            }
            
            // Update hidden select
            const select = document.getElementById('periodSelect' + cartId);
            if (select) select.value = years;
            
            console.log('[Cart] Calling updateRenewal with:', { cartId, regPrice, renPrice });
            
            // Call existing updateRenewal function
            updateRenewal(cartId, regPrice, renPrice);
        }

        // ========== EXISTING RENEWAL UPDATE FUNCTION ==========
        function updateRenewal(itemId, registrationPrice, renewalPrice) {
            const select = document.querySelector(`select[data-item-id="${itemId}"]`);
            const years = parseInt(select.value);
            
            console.log('[Cart] updateRenewal called:', { itemId, years, registrationPrice, renewalPrice });
            
            // Check if currency functions are available
            const currencyFunctionsAvailable = typeof getCurrentCurrency === 'function' && 
                                               typeof convertPrice === 'function' && 
                                               typeof formatCurrency === 'function';
            
            if (!currencyFunctionsAvailable) {
                console.warn('[Cart] Currency functions not yet loaded, using USD fallback');
            }
            
            // Calculate renewal date
            const today = new Date();
            const renewalDate = new Date(today.setFullYear(today.getFullYear() + years));
            const formattedDate = renewalDate.toLocaleDateString('en-US', { 
                month: 'short', 
                day: 'numeric', 
                year: 'numeric' 
            });
            
            // Update renewal date display
            document.getElementById(`renewal-date-${itemId}`).textContent = formattedDate;
            
            // Update renewal price with currency conversion
            const renewalPriceElement = document.getElementById(`renewal-price-${itemId}`);
            renewalPriceElement.setAttribute('data-price-usd', renewalPrice.toFixed(2));
            
            if (currencyFunctionsAvailable) {
                const convertedRenewal = convertPrice(renewalPrice);
                renewalPriceElement.textContent = formatCurrency(convertedRenewal) + '/year';
            } else {
                renewalPriceElement.textContent = '$' + renewalPrice.toFixed(2) + '/year';
            }
            
            // Calculate domain price: registration for 1st year + renewal for additional years
            let domainPriceUSD;
            if (years == 1) {
                domainPriceUSD = registrationPrice;
            } else {
                domainPriceUSD = registrationPrice + ((years - 1) * renewalPrice);
            }
            
            // Calculate ICANN fees
            const icannFee = 0.18;
            const totalIcannFeeUSD = icannFee * years;
            
            console.log('[Cart] Calculated USD prices:', {
                domainPriceUSD,
                totalIcannFeeUSD
            });
            
            // Update the pricing breakdown with currency conversion
            const basePriceElement = document.querySelector(`[data-item-id="${itemId}"]`).closest('.cart-item').querySelector('.pricing-right .price-row:first-child .price-value');
            const icannElement = document.querySelector(`[data-item-id="${itemId}"]`).closest('.cart-item').querySelector('.pricing-right .price-row:nth-child(2) .price-value');
            const subtotalElement = document.querySelector(`[data-subtotal="${itemId}"]`);
            
            console.log('[Cart] Found elements:', {
                basePriceElement: !!basePriceElement,
                icannElement: !!icannElement,
                subtotalElement: !!subtotalElement,
                subtotalSelector: `[data-subtotal="${itemId}"]`
            });
            
            if (!subtotalElement) {
                console.error('[Cart] ERROR: Cannot find subtotal element with selector:', `[data-subtotal="${itemId}"]`);
                console.log('[Cart] Available subtotal elements:', document.querySelectorAll('[data-subtotal]'));
                // Try alternative selector
                const altSubtotal = document.querySelector(`[data-item-id="${itemId}"]`).closest('.cart-item').querySelector('.subtotal-value');
                console.log('[Cart] Alternative subtotal element found:', !!altSubtotal);
                if (altSubtotal) {
                    console.log('[Cart] Using alternative subtotal element');
                }
            }
            
            // Store USD values
            if (basePriceElement) {
                basePriceElement.setAttribute('data-price-usd', domainPriceUSD.toFixed(2));
            }
            if (icannElement) {
                icannElement.setAttribute('data-price-usd', totalIcannFeeUSD.toFixed(2));
            }
            
            // Display with currency conversion or fallback to USD
            if (currencyFunctionsAvailable) {
                const convertedDomain = convertPrice(domainPriceUSD);
                const convertedIcann = convertPrice(totalIcannFeeUSD);
                
                console.log('[Cart] Converted prices:', {
                    domainPriceUSD,
                    convertedDomain,
                    totalIcannFeeUSD,
                    convertedIcann
                });
                
                const formattedDomain = formatCurrency(convertedDomain);
                const formattedIcann = formatCurrency(convertedIcann);
                
                console.log('[Cart] Formatted prices:', {
                    formattedDomain,
                    formattedIcann
                });
                
                basePriceElement.textContent = formattedDomain;
                icannElement.textContent = formattedIcann;
                
                console.log('[Cart] DOM updated with:', {
                    domainElement: basePriceElement.textContent,
                    icannElement: icannElement.textContent
                });
            } else {
                basePriceElement.textContent = '$' + domainPriceUSD.toFixed(2);
                icannElement.textContent = '$' + totalIcannFeeUSD.toFixed(2);
            }
            
            // Calculate final subtotal (domain + ICANN - any discount + hosting)
            const discountRow = document.querySelector(`[data-item-id="${itemId}"]`).closest('.cart-item').querySelector('.pricing-right .price-row[style*="color: #10b981"]');
            let discountUSD = 0;
            if (discountRow) {
                const discountText = discountRow.querySelector('.price-value').textContent;
                discountUSD = parseFloat(discountText.replace(/[^0-9.]/g, '')) || 0;
            }
            
            const cartItem = document.querySelector(`[data-item-id="${itemId}"]`).closest('.cart-item');
            const hostingPriceUSD = parseFloat(cartItem.getAttribute('data-hosting-price') || 0);
            
            const yearlyTotalUSD = domainPriceUSD + totalIcannFeeUSD - discountUSD + hostingPriceUSD;
            
            console.log('[Cart] Subtotal calculation:', {
                domainPriceUSD,
                totalIcannFeeUSD,
                discountUSD,
                hostingPriceUSD,
                yearlyTotalUSD
            });
            
            // Store USD and display converted subtotal
            let finalSubtotalElement = subtotalElement;
            if (!finalSubtotalElement) {
                // Fallback: try alternative selector
                finalSubtotalElement = document.querySelector(`[data-item-id="${itemId}"]`)?.closest('.cart-item')?.querySelector('.subtotal-value');
                console.log('[Cart] Using fallback subtotal element:', !!finalSubtotalElement);
            }
            
            if (finalSubtotalElement) {
                finalSubtotalElement.setAttribute('data-price-usd', yearlyTotalUSD.toFixed(2));
                
                if (currencyFunctionsAvailable) {
                    const convertedTotal = convertPrice(yearlyTotalUSD);
                    const formattedTotal = formatCurrency(convertedTotal);
                    
                    console.log('[Cart] Subtotal conversion:', {
                        yearlyTotalUSD,
                        convertedTotal,
                        formattedTotal
                    });
                    
                    finalSubtotalElement.textContent = formattedTotal;
                    
                    console.log('[Cart] Subtotal DOM updated:', finalSubtotalElement.textContent);
                } else {
                    finalSubtotalElement.textContent = '$' + yearlyTotalUSD.toFixed(2);
                }
            } else {
                console.error('[Cart] ERROR: Could not find subtotal element at all!');
            }
            
            console.log('[Cart] Updated prices:', {
                domainPriceUSD,
                totalIcannFeeUSD,
                yearlyTotalUSD,
                currency: currencyFunctionsAvailable ? getCurrentCurrency() : 'USD (fallback)'
            });
            
            // Update cart totals
            updateCartTotals();
            
            // Save to database
            fetch(`{{ url('/cart') }}/${itemId}/period`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ years: years })
            }).catch(error => console.error('Error:', error));
        }

        function updateCartTotals() {
            console.log('[Cart] updateCartTotals called');
            
            let domainTotalUSD = 0;
            let icannTotalUSD = 0;
            let hostingTotalUSD = 0;
            let discountTotalUSD = 0;
            let itemCount = 0;
            let hostingPlanNames = [];
            
            // Calculate totals from data-price-usd attributes
            const cartItems = document.querySelectorAll('.cart-item');
            cartItems.forEach(item => {
                const select = item.querySelector('.period-select');
                const years = parseInt(select.value);
                
                // Get base price from data-price-usd attribute OR text content as fallback
                const basePriceElement = item.querySelector('.pricing-right .price-row:first-child .price-value');
                let basePriceUSD = parseFloat(basePriceElement.getAttribute('data-price-usd'));
                
                // Fallback: if data-price-usd not set, extract from text
                if (!basePriceUSD || isNaN(basePriceUSD)) {
                    const text = basePriceElement.textContent.trim();
                    const match = text.match(/\$([0-9,]+\.?\d*)/);
                    if (match) {
                        basePriceUSD = parseFloat(match[1].replace(/,/g, ''));
                        // Store it for future use
                        basePriceElement.setAttribute('data-price-usd', basePriceUSD.toFixed(2));
                    } else {
                        basePriceUSD = 0;
                    }
                }
                
                domainTotalUSD += basePriceUSD;
                icannTotalUSD += (0.18 * years);
                itemCount++;
                
                // Get discount if exists
                const discountRow = item.querySelector('.pricing-right .price-row[style*="color: #10b981"]');
                if (discountRow) {
                    const discountElement = discountRow.querySelector('.price-value');
                    let discountUSD = parseFloat(discountElement.getAttribute('data-price-usd'));
                    
                    // Fallback: extract from text
                    if (!discountUSD || isNaN(discountUSD)) {
                        const text = discountElement.textContent.trim();
                        const match = text.match(/\$([0-9,]+\.?\d*)/);
                        if (match) {
                            discountUSD = parseFloat(match[1].replace(/,/g, ''));
                            discountElement.setAttribute('data-price-usd', discountUSD.toFixed(2));
                        } else {
                            discountUSD = 0;
                        }
                    }
                    
                    discountTotalUSD += discountUSD;
                }
                
                // Add hosting price if exists
                const hostingPriceUSD = parseFloat(item.getAttribute('data-hosting-price') || 0);
                if (hostingPriceUSD > 0) {
                    hostingTotalUSD += hostingPriceUSD;
                    const hostingInfo = item.querySelector('.hosting-selected-info');
                    if (hostingInfo) {
                        const planNameElement = hostingInfo.querySelector('.hosting-plan-name');
                        if (planNameElement) {
                            hostingPlanNames.push(planNameElement.textContent.trim());
                        }
                    }
                }
            });
            
            console.log('[Cart] Calculated USD totals:', {
                domainTotalUSD,
                icannTotalUSD,
                hostingTotalUSD,
                discountTotalUSD
            });
            
            // Check if currency functions are available
            const currencyAvailable = typeof getCurrentCurrency === 'function' && 
                                     typeof convertPrice === 'function' && 
                                     typeof formatCurrency === 'function';
            
            // Update order summary with currency conversion
            document.getElementById('cart-count').textContent = itemCount;
            
            const domainTotalElement = document.getElementById('domain-total');
            const icannTotalElement = document.getElementById('icann-total');
            
            if (currencyAvailable) {
                domainTotalElement.setAttribute('data-price-usd', domainTotalUSD.toFixed(2));
                domainTotalElement.textContent = formatCurrency(convertPrice(domainTotalUSD));
                
                icannTotalElement.setAttribute('data-price-usd', icannTotalUSD.toFixed(2));
                icannTotalElement.textContent = formatCurrency(convertPrice(icannTotalUSD));
            } else {
                domainTotalElement.textContent = '$' + domainTotalUSD.toFixed(2);
                icannTotalElement.textContent = '$' + icannTotalUSD.toFixed(2);
            }
            
            // Show/hide and update discount row
            const discountRow = document.getElementById('discount-row');
            if (discountTotalUSD > 0) {
                discountRow.style.display = 'flex';
                const discountElement = document.getElementById('discount-total');
                if (currencyAvailable) {
                    discountElement.setAttribute('data-price-usd', discountTotalUSD.toFixed(2));
                    discountElement.textContent = '-' + formatCurrency(convertPrice(discountTotalUSD));
                } else {
                    discountElement.textContent = '-$' + discountTotalUSD.toFixed(2);
                }
            } else {
                discountRow.style.display = 'none';
            }
            
            
            // Show/hide hosting row and update label
            const hostingRow = document.getElementById('hosting-row');
            const hostingTotalElement = document.getElementById('hosting-total');
            const hostingLabelElement = document.getElementById('hosting-label');
            
            if (hostingTotalUSD > 0) {
                hostingRow.style.display = 'flex';
                
                if (currencyAvailable) {
                    hostingTotalElement.setAttribute('data-price-usd', hostingTotalUSD.toFixed(2));
                    hostingTotalElement.textContent = formatCurrency(convertPrice(hostingTotalUSD));
                } else {
                    hostingTotalElement.textContent = '$' + hostingTotalUSD.toFixed(2);
                }
                
                // Set label to show plan name(s)
                if (hostingPlanNames.length === 1) {
                    hostingLabelElement.textContent = hostingPlanNames[0];
                } else if (hostingPlanNames.length > 1) {
                    hostingLabelElement.textContent = 'Hosting (Multiple)';
                } else {
                    hostingLabelElement.textContent = 'Hosting';
                }
            } else {
                hostingRow.style.display = 'none';
            }
            
            // Calculate grand total: domain + icann + hosting - discount
            const grandTotalUSD = domainTotalUSD + icannTotalUSD + hostingTotalUSD - discountTotalUSD;
            
            console.log('[Cart] Grand total calculation:', {
                domainTotalUSD,
                icannTotalUSD,
                hostingTotalUSD,
                discountTotalUSD,
                grandTotalUSD
            });
            
            const grandTotalElement = document.getElementById('grand-total');
            if (currencyAvailable) {
                grandTotalElement.setAttribute('data-price-usd', grandTotalUSD.toFixed(2));
                grandTotalElement.textContent = formatCurrency(convertPrice(grandTotalUSD));
            } else {
                grandTotalElement.textContent = '$' + grandTotalUSD.toFixed(2);
            }
            
            console.log('[Cart] Order Summary updated successfully');
        }

        // Promo Code Functions
        function applyPromoCode() {
            const code = document.getElementById('promoCode').value.trim();
            const btn = document.getElementById('applyPromoBtn');
            const btnText = document.getElementById('applyBtnText');
            const btnSpinner = document.getElementById('applyBtnSpinner');
            
            if (!code) {
                showPromoMessage('Please enter a promo code', 'error');
                return;
            }
            
            // Show loading state
            btn.disabled = true;
            btnText.style.display = 'none';
            btnSpinner.style.display = 'inline-block';
            
            fetch('{{ url('/cart/apply-promo') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ code: code })
            })
            .then(response => response.json())
            .then(data => {
                // Reset button state
                btn.disabled = false;
                btnText.style.display = 'inline';
                btnSpinner.style.display = 'none';
                
                if (data.success) {
                    showPromoMessage(data.message, 'success');
                    
                    // Reload to update all prices and discounts
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                } else {
                    // Check if authentication is required
                    if (data.redirect) {
                        showPromoMessage(data.message, 'error');
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1500);
                    } else {
                        showPromoMessage(data.message, 'error');
                    }
                }
            })
            .catch(error => {
                console.error('Error applying promo code:', error);
                showPromoMessage('Failed to apply promo code', 'error');
                
                // Reset button state
                btn.disabled = false;
                btnText.style.display = 'inline';
                btnSpinner.style.display = 'none';
            });
        }

        function removePromoCode() {
            console.log('Removing promo code...');
            
            fetch('{{ url('/cart/remove-promo') }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    console.log('Promo code removed successfully, reloading...');
                    // Reload page to reset all item discounts and show empty promo input
                    location.reload();
                } else {
                    console.error('Failed to remove promo code:', data.message);
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error removing promo code:', error);
                alert('An error occurred. Please try again.');
            });
        }

        function showPromoMessage(message, type) {
            const messageEl = document.getElementById('promoMessage');
            messageEl.textContent = message;
            messageEl.style.color = type === 'success' ? '#10b981' : '#ef4444';
            messageEl.style.marginTop = '8px';
            messageEl.style.fontSize = '13px';
            
            setTimeout(() => {
                messageEl.textContent = '';
            }, 3000);
        }

        function applyCoupon() {
            const couponCode = document.getElementById('couponCode').value.trim().toUpperCase();
            const messageElement = document.getElementById('couponMessage');
            
            if (!couponCode) {
                messageElement.className = 'coupon-message error';
                messageElement.textContent = 'Please enter a coupon code';
                return;
            }
            
            // Placeholder - Replace with actual API call
            messageElement.className = 'coupon-message error';
            messageElement.textContent = 'Invalid coupon code. Please try again.';
            
            // Example success (uncomment when implementing):
            // messageElement.className = 'coupon-message success';
            // messageElement.textContent = '✓ Coupon applied! You saved $10.00';
        }

        function toggleAddons(itemId) {
            const content = document.getElementById(`addons-${itemId}`);
            const icon = document.getElementById(`toggle-icon-${itemId}`);
            
            content.classList.toggle('show');
            icon.classList.toggle('expanded');
        }

        function openHostingModal(itemId, hostingType) {
            currentItemId = itemId;
            currentHostingType = hostingType;
            
            const title = hostingType === 'shared' ? 'Shared Hosting Plans' : 'Dedicated Server Plans';
            document.getElementById('modalTitle').textContent = title;
            
            const plans = hostingPlans[hostingType];
            const container = document.getElementById('hostingPlansContainer');
            container.innerHTML = '';
            
            if (hostingType === 'dedicated') {
                // Table layout for dedicated servers
                const tableHTML = `
                    <div class="dedicated-table-container">
                        <table class="dedicated-table">
                            <thead>
                                <tr>
                                    <th>Server Name</th>
                                    <th>RAM</th>
                                    <th>Storage</th>
                                    <th>Bandwidth</th>
                                    <th>Price</th>
                                    <th>Billing</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${plans.map((plan, index) => `
                                    <tr>
                                        <td class="server-name">${plan.name}</td>
                                        <td>${plan.ram}</td>
                                        <td>${plan.storage}</td>
                                        <td>${plan.bandwidth}</td>
                                        <td class="price-cell" data-price-cell="${index}" data-base-price="${plan.price}">$${(plan.price * 12).toFixed(2)}</td>
                                        <td>
                                            <select class="table-billing-select" data-plan-index="${index}" onchange="updateDedicatedPrice(${index}, ${plan.price})">
                                                <option value="1">Monthly</option>
                                                <option value="12" selected>Yearly</option>
                                            </select>
                                        </td>
                                        <td>
                                            <button class="btn-add-server" onclick="selectDedicatedServer('${plan.name}', ${plan.price}, ${index})">
                                                Add
                                            </button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
                container.innerHTML = tableHTML;
            } else {
                // Card layout for shared hosting
                plans.forEach(plan => {
                    const planHTML = `
                        <div class="hosting-plan plan-${hostingType}">
                            <svg class="plan-icon" fill="currentColor" viewBox="0 0 24 24">
                                ${plan.icon}
                            </svg>
                            <div class="plan-name">${plan.name}</div>
                            
                            <!-- Billing Period Selector -->
                            <select class="billing-period-select" onchange="updatePlanPrice(this, ${plan.price})">
                                <option value="1">Monthly</option>
                                <option value="12" selected>Yearly</option>
                            </select>
                            
                            <div class="plan-price" data-base-price="${plan.price}">$${(plan.price * 12).toFixed(2)}</div>
                            <div class="plan-period">per year</div>
                            <ul class="plan-features">
                                ${plan.features.map(feature => `
                                    <li class="plan-feature">
                                        <svg class="feature-icon" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        ${feature}
                                    </li>
                                `).join('')}
                            </ul>
                            <button class="btn-select-plan" onclick="selectPlanWithPeriod(this, '${hostingType}', '${plan.name}', ${plan.price})">Select Plan</button>
                        </div>
                    `;
                    container.innerHTML += planHTML;
                });
            }
            
            document.getElementById('hostingModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function updateDedicatedPrice(planIndex, basePrice) {
            const billingSelect = document.querySelector(`[data-plan-index="${planIndex}"]`);
            const priceCell = document.querySelector(`[data-price-cell="${planIndex}"]`);
            const months = parseInt(billingSelect.value);
            
            const totalPrice = basePrice * months;
            priceCell.textContent = `$${totalPrice.toFixed(2)}`;
        }

        function selectDedicatedServer(serverName, basePrice, planIndex) {
            const billingSelect = document.querySelector(`[data-plan-index="${planIndex}"]`);
            const months = parseInt(billingSelect.value);
            
            // Pass billing period to selectPlan
            selectPlan('dedicated', serverName, basePrice, months);
        }

        function updatePlanPrice(selectElement, basePrice) {
            const months = parseInt(selectElement.value);
            const planCard = selectElement.closest('.hosting-plan');
            const priceElement = planCard.querySelector('.plan-price');
            const periodElement = planCard.querySelector('.plan-period');
            
            const totalPrice = basePrice * months;
            priceElement.textContent = `$${totalPrice.toFixed(2)}`;
            periodElement.textContent = months === 1 ? 'per month' : 'per year';
        }

        function selectPlanWithPeriod(buttonElement, hostingType, planName, basePrice) {
            const planCard = buttonElement.closest('.hosting-plan');
            const billingSelect = planCard.querySelector('.billing-period-select');
            const months = parseInt(billingSelect.value);
            
            // Pass the billing period to selectPlan
            selectPlan(hostingType, planName, basePrice, months);
        }

        function closeHostingModal() {
            document.getElementById('hostingModal').classList.remove('show');
            document.body.style.overflow = '';
            currentItemId = null;
            currentHostingType = null;
        }

        function selectPlan(hostingType, planName, price, billingMonths = 12) {
            console.log(`Selected ${planName} for item ${currentItemId} at $${price}/mo for ${billingMonths} months`);
            
            // Add hosting to the cart item visually
            const cartItem = document.querySelector(`[data-id="${currentItemId}"]`);
            if (cartItem) {
                // Remove previous hosting if exists
                const existingHosting = cartItem.querySelector('.hosting-selected-info');
                if (existingHosting) {
                    const oldHostingPrice = parseFloat(cartItem.getAttribute('data-hosting-price') || 0);
                    const currentSubtotal = parseFloat(document.querySelector(`[data-subtotal="${currentItemId}"]`).textContent.replace('$', ''));
                    document.querySelector(`[data-subtotal="${currentItemId}"]`).textContent = `$${(currentSubtotal - oldHostingPrice).toFixed(2)}`;
                    existingHosting.remove();
                }
                
                // Check if hosting info already exists
                let hostingInfo = cartItem.querySelector('.hosting-selected-info');
                if (!hostingInfo) {
                    // Create hosting info element
                    hostingInfo = document.createElement('div');
                    hostingInfo.className = 'hosting-selected-info';
                    hostingInfo.style.cssText = 'margin-top: 12px; padding: 12px; background: #f0fdf4; border-left: 3px solid #10b981; border-radius: 6px;';
                    
                    const addonsSection = cartItem.querySelector('.hosting-addons');
                    addonsSection.parentNode.insertBefore(hostingInfo, addonsSection.nextSibling);
                }
                
                // Update hosting info
                hostingInfo.innerHTML = `
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <div style="font-size: 13px; color: #059669; font-weight: 600; margin-bottom: 4px;">
                                <svg style="width: 14px; height: 14px; display: inline-block; margin-right: 4px;" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Hosting Added
                            </div>
                            <div class="hosting-plan-name" style="font-size: 14px; color: #2d3748; font-weight: 600;">${planName}</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 16px; font-weight: 700; color: #10b981;">$${price.toFixed(2)}/mo</div>
                            <button onclick="removeHosting(${currentItemId})" style="font-size: 12px; color: #ef4444; background: none; border: none; cursor: pointer; text-decoration: underline; margin-top: 4px;">Remove</button>
                        </div>
                    </div>
                `;
                
                // Calculate hosting price based on billing period
                const totalHostingPrice = price * billingMonths;
                const currentSubtotal = parseFloat(document.querySelector(`[data-subtotal="${currentItemId}"]`).textContent.replace('$', ''));
                const newSubtotal = currentSubtotal + totalHostingPrice;
                
                // Store hosting price in data attribute
                cartItem.setAttribute('data-hosting-price', totalHostingPrice);
                
                // Update subtotal
                document.querySelector(`[data-subtotal="${currentItemId}"]`).textContent = `$${newSubtotal.toFixed(2)}`;
                
                // Update cart totals
                updateCartTotals();
                
                // Save to database
                fetch(`{{ url('/cart') }}/${currentItemId}/hosting`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        hosting_type: hostingType,
                        hosting_plan: planName,
                        hosting_price: price
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Hosting saved to database');
                })
                .catch(error => {
                    console.error('Error saving hosting:', error);
                });
            }
            
            closeHostingModal();
        }

        function removeHosting(itemId) {
            const cartItem = document.querySelector(`[data-id="${itemId}"]`);
            const hostingInfo = cartItem.querySelector('.hosting-selected-info');
            const hostingPrice = parseFloat(cartItem.getAttribute('data-hosting-price') || 0);
            
            if (hostingInfo) {
                hostingInfo.remove();
                cartItem.removeAttribute('data-hosting-price');
                
                // Update subtotal
                const currentSubtotal = parseFloat(document.querySelector(`[data-subtotal="${itemId}"]`).textContent.replace('$', ''));
                const newSubtotal = currentSubtotal - hostingPrice;
                document.querySelector(`[data-subtotal="${itemId}"]`).textContent = `$${newSubtotal.toFixed(2)}`;
                
                // Update cart totals
                updateCartTotals();
                
                // Remove from database (set to null)
                fetch(`{{ url('/cart') }}/${itemId}/hosting`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        hosting_type: null,
                        hosting_plan: null,
                        hosting_price: null
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Hosting removed from database');
                })
                .catch(error => {
                    console.error('Error removing hosting:', error);
                });
            }
        }

        document.addEventListener('click', function(event) {
            const modal = document.getElementById('hostingModal');
            if (event.target === modal) {
                closeHostingModal();
            }
        });

        function removeItem(itemId) {
            fetch(`{{ url('/cart') }}/${itemId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function clearCart() {
            if (confirm('Are you sure you want to clear all items from your cart?')) {
                fetch('{{ url('/cart/clear') }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear domain-check search results from sessionStorage
                        sessionStorage.removeItem('lastSearchedDomain');
                        sessionStorage.removeItem('lastSearchResults');
                        sessionStorage.removeItem('lastSuggestions');
                        console.log('[Cart] Cleared domain-check sessionStorage');
                        
                        // Reload the page to show empty cart
                        window.location.reload();
                    } else {
                        alert('Failed to clear cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while clearing the cart');
                });
            }
        }

        // Initialize cart totals on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCartTotals();
        });

        // Proceed to checkout function
        function proceedToCheckout() {
            window.location.href = '{{ route("checkout") }}';
        }

        // ============= CURRENCY CONVERSION SYSTEM FOR CART PAGE =============
        console.log('[Cart] Currency conversion script loaded');
        
        // Currency helper functions (local copies for this page)
        function getCurrentCurrency() {
            return localStorage.getItem('selectedCurrency') || 'USD';
        }
        
        function getExchangeRate(currency) {
            const cachedRates = localStorage.getItem('exchangeRatesCache');
            if (cachedRates) {
                try {
                    const rates = JSON.parse(cachedRates);
                    return rates[currency]?.rate || 1;
                } catch (e) {
                    console.error('[Cart] Error parsing exchange rates:', e);
                }
            }
            return 1;
        }
        
        function getCurrencySymbol(currency) {
            const symbols = {
                USD: '$', EUR: '€', GBP: '£', CAD: 'C$', AUD: 'A$', NZD: 'NZ$',
                JPY: '¥', CNY: '¥', SGD: 'S$', CHF: 'CHF', AED: 'AED',
                LKR: 'Rs', INR: '₹', KRW: '₩', MXN: 'MX$', BRL: 'R$',
                ZAR: 'R', MYR: 'RM', THB: '฿'
            };
            return symbols[currency] || '$';
        }
        
        function convertPrice(usdPrice, targetCurrency = null) {
            const currency = targetCurrency || getCurrentCurrency();
            const rate = getExchangeRate(currency);
            return usdPrice * rate;
        }
        
        function formatCurrency(amount, currency = null) {
            const curr = currency || getCurrentCurrency();
            const symbol = getCurrencySymbol(curr);
            
            if (curr === 'LKR' || curr === 'INR' || curr === 'JPY' || curr === 'CNY' || curr === 'KRW' || curr === 'THB') {
                return symbol + amount.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            } else {
                return symbol + amount.toFixed(2);
            }
        }
        
        // Currency conversion initialization
        document.addEventListener('DOMContentLoaded', function() {
            console.log('[Cart] ========== CURRENCY SYSTEM INITIALIZING ==========');
            console.log('[Cart] Current currency:', getCurrentCurrency());
            
            // Function to extract USD prices from HTML
            function extractInitialPrices() {
                console.log('[Cart] Extracting USD prices from server-rendered HTML...');
                
                // Extract from price-value elements
                document.querySelectorAll('.price-value').forEach((el, idx) => {
                    if (!el.getAttribute('data-price-usd')) {
                        const text = el.textContent.trim();
                        const match = text.match(/\$([0-9,]+\.?\d*)/);
                        if (match) {
                            const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                            el.setAttribute('data-price-usd', usdPrice);
                            console.log('[Cart] Extracted price-value #' + idx + ':', usdPrice);
                        }
                    }
                });
                
                // Extract from subtotal-value elements
                document.querySelectorAll('.subtotal-value').forEach((el, idx) => {
                    if (!el.getAttribute('data-price-usd')) {
                        const text = el.textContent.trim();
                        const match = text.match(/\$([0-9,]+\.?\d*)/);
                        if (match) {
                            const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                            el.setAttribute('data-price-usd', usdPrice);
                            console.log('[Cart] Extracted subtotal #' + idx + ':', usdPrice);
                        }
                    }
                });
                
                // Extract renewal prices
                document.querySelectorAll('.renewal-price').forEach((el, idx) => {
                    if (!el.getAttribute('data-price-usd')) {
                        const text = el.textContent.trim();
                        const match = text.match(/\$([0-9,]+\.?\d*)/);
                        if (match) {
                            const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                            el.setAttribute('data-price-usd', usdPrice);
                            console.log('[Cart] Extracted renewal price #' + idx + ':', usdPrice);
                        }
                    }
                });
                
                // Extract Order Summary prices
                const domainTotal = document.getElementById('domain-total');
                if (domainTotal && !domainTotal.getAttribute('data-price-usd')) {
                    const text = domainTotal.textContent.trim();
                    const match = text.match(/\$([0-9,]+\.?\d*)/);
                    if (match) {
                        const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                        domainTotal.setAttribute('data-price-usd', usdPrice);
                        console.log('[Cart] Extracted domain-total:', usdPrice);
                    }
                }
                
                const icannTotal = document.getElementById('icann-total');
                if (icannTotal && !icannTotal.getAttribute('data-price-usd')) {
                    const text = icannTotal.textContent.trim();
                    const match = text.match(/\$([0-9,]+\.?\d*)/);
                    if (match) {
                        const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                        icannTotal.setAttribute('data-price-usd', usdPrice);
                        console.log('[Cart] Extracted icann-total:', usdPrice);
                    }
                }
                
                const hostingTotal = document.getElementById('hosting-total');
                if (hostingTotal && !hostingTotal.getAttribute('data-price-usd')) {
                    const text = hostingTotal.textContent.trim();
                    const match = text.match(/\$([0-9,]+\.?\d*)/);
                    if (match) {
                        const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                        hostingTotal.setAttribute('data-price-usd', usdPrice);
                        console.log('[Cart] Extracted hosting-total:', usdPrice);
                    }
                }
                
                const discountTotal = document.getElementById('discount-total');
                if (discountTotal && !discountTotal.getAttribute('data-price-usd')) {
                    const text = discountTotal.textContent.trim();
                    const match = text.match(/-?\$([0-9,]+\.?\d*)/);
                    if (match) {
                        const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                        discountTotal.setAttribute('data-price-usd', usdPrice);
                        console.log('[Cart] Extracted discount-total:', usdPrice);
                    }
                }
                
                // Extract summary grand total
                const summaryGrandTotal = document.getElementById('grand-total');
                if (summaryGrandTotal && !summaryGrandTotal.getAttribute('data-price-usd')) {
                    const text = summaryGrandTotal.textContent.trim();
                    const match = text.match(/\$([0-9,]+\.?\d*)/);
                    if (match) {
                        const usdPrice = parseFloat(match[1].replace(/,/g, ''));
                        summaryGrandTotal.setAttribute('data-price-usd', usdPrice);
                        console.log('[Cart] Extracted summary grand total:', usdPrice);
                    }
                }
                
                console.log('[Cart] ✅ USD price extraction complete');
            }
            
            // Function to update all prices to selected currency
            function updateAllCartPrices() {
                const currency = getCurrentCurrency();
                console.log('[Cart] ========== UPDATING ALL PRICES TO ' + currency + ' ==========');
                
                let updateCount = 0;
                
                // Update price-value elements
                document.querySelectorAll('.price-value').forEach(el => {
                    const usdPrice = parseFloat(el.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        el.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                });
                
                // Update subtotal-value elements
                document.querySelectorAll('.subtotal-value').forEach(el => {
                    const usdPrice = parseFloat(el.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        el.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                });
                
                // Update renewal prices (keep /year suffix)
                document.querySelectorAll('.renewal-price').forEach(el => {
                    const usdPrice = parseFloat(el.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        el.textContent = formatCurrency(converted) + '/year';
                        updateCount++;
                    }
                });
                
                // Update Order Summary prices
                const domainTotal = document.getElementById('domain-total');
                if (domainTotal) {
                    const usdPrice = parseFloat(domainTotal.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        domainTotal.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                }
                
                const icannTotal = document.getElementById('icann-total');
                if (icannTotal) {
                    const usdPrice = parseFloat(icannTotal.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        icannTotal.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                }
                
                const hostingTotal = document.getElementById('hosting-total');
                if (hostingTotal) {
                    const usdPrice = parseFloat(hostingTotal.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        hostingTotal.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                }
                
                const discountTotal = document.getElementById('discount-total');
                if (discountTotal) {
                    const usdPrice = parseFloat(discountTotal.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        discountTotal.textContent = '-' + formatCurrency(converted);
                        updateCount++;
                    }
                }
                
                // Update summary grand total
                const summaryGrandTotal = document.getElementById('grand-total');
                if (summaryGrandTotal) {
                    const usdPrice = parseFloat(summaryGrandTotal.getAttribute('data-price-usd')) || 0;
                    if (usdPrice > 0) {
                        const converted = convertPrice(usdPrice);
                        summaryGrandTotal.textContent = formatCurrency(converted);
                        updateCount++;
                    }
                }
                
                console.log('[Cart] ✅ Updated ' + updateCount + ' prices to ' + currency);
            }
            
            // Extract prices on load
            extractInitialPrices();
            
            // Convert to selected currency after brief delay
            setTimeout(function() {
                console.log('[Cart] Running initial currency conversion...');
                updateAllCartPrices();
            }, 300);
            
            // Listen for currency changes from header
            console.log('[Cart] Registering currency change listener...');
            window.addEventListener('currencyChanged', function(event) {
                console.log('[Cart] ⚡⚡⚡ CURRENCY CHANGED EVENT RECEIVED ⚡⚡⚡');
                console.log('[Cart] Event detail:', event.detail);
                updateAllCartPrices();
            });
            
            console.log('[Cart] ✅ Currency system initialized successfully');
        });
    </script>
    
    @include('components.footer')
</body>
</html>
```
