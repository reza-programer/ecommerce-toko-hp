<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Processing - PhoneStore</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-dark: #3a56d4;
            --secondary-color: #7209b7;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --dark-color: #1e293b;
            --gray-color: #64748b;
            --light-gray: #e2e8f0;
            --light-bg: #f8fafc;
            --border-radius: 16px;
            --border-radius-sm: 10px;
            --box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            --box-shadow-lg: 0 10px 40px rgba(15, 23, 42, 0.12);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .payment-container {
            width: 100%;
            max-width: 500px;
        }

        /* Payment Card */
        .payment-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow-lg);
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Header */
        .payment-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .payment-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .header-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
            position: relative;
            z-index: 1;
        }

        .payment-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .payment-header p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
            max-width: 400px;
            margin: 0 auto;
            line-height: 1.5;
            position: relative;
            z-index: 1;
        }

        /* Content */
        .payment-content {
            padding: 30px;
        }

        /* Order Summary */
        .order-summary {
            background: var(--light-bg);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid var(--light-gray);
        }

        .summary-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .summary-header i {
            color: var(--primary-color);
            font-size: 20px;
        }

        .summary-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed var(--light-gray);
            font-size: 14px;
        }

        .summary-item:last-child {
            border-bottom: none;
            font-weight: 600;
            color: var(--dark-color);
            font-size: 16px;
            padding-top: 12px;
        }

        .item-label {
            color: var(--gray-color);
        }

        .item-value {
            font-weight: 500;
            color: var(--dark-color);
        }

        /* Payment Methods */
        .payment-methods {
            margin-bottom: 25px;
        }

        .methods-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .methods-header i {
            color: var(--primary-color);
            font-size: 20px;
        }

        .methods-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .methods-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .methods-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .method-item {
            border: 2px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .method-item:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        .method-item.active {
            border-color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .method-icon {
            font-size: 24px;
            margin-bottom: 8px;
            color: var(--primary-color);
        }

        .method-name {
            font-size: 12px;
            font-weight: 600;
            color: var(--dark-color);
        }

        /* Loading Animation */
        .loading-container {
            text-align: center;
            padding: 30px 0;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid var(--light-gray);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            margin: 0 auto 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 16px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .loading-subtext {
            font-size: 14px;
            color: var(--gray-color);
            max-width: 300px;
            margin: 0 auto;
            line-height: 1.5;
        }

        /* Footer */
        .payment-footer {
            padding: 20px 30px;
            background: var(--light-bg);
            border-top: 1px solid var(--light-gray);
            text-align: center;
        }

        .security-badges {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--gray-color);
        }

        .security-badge i {
            color: var(--success-color);
            font-size: 16px;
        }

        .footer-text {
            font-size: 12px;
            color: var(--gray-color);
            line-height: 1.5;
        }

        /* Back Button */
        .back-container {
            text-align: center;
            margin-top: 20px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: white;
            border: 1px solid var(--light-gray);
            border-radius: var(--border-radius-sm);
            color: var(--dark-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: var(--transition);
        }

        .back-button:hover {
            background: var(--light-bg);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Snap Container (Hidden) */
        .snap-container {
            display: none;
        }

        /* Progress Bar */
        .progress-container {
            width: 100%;
            height: 4px;
            background: var(--light-gray);
            border-radius: 2px;
            margin: 20px 0 30px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
            animation: progressAnimation 2s ease-in-out infinite;
        }

        @keyframes progressAnimation {
            0% { width: 0%; }
            50% { width: 100%; }
            100% { width: 0%; }
        }

        /* Countdown Timer */
        .countdown-timer {
            text-align: center;
            margin-bottom: 25px;
        }

        .timer-text {
            font-size: 14px;
            color: var(--gray-color);
            margin-bottom: 8px;
        }

        .timer-display {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-color);
            font-family: 'Courier New', monospace;
            background: var(--light-bg);
            padding: 10px 20px;
            border-radius: var(--border-radius-sm);
            display: inline-block;
            border: 2px solid var(--light-gray);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .payment-header {
                padding: 20px;
            }
            
            .payment-content {
                padding: 20px;
            }
            
            .payment-footer {
                padding: 15px 20px;
            }
        }

        @media (max-width: 480px) {
            .payment-header h1 {
                font-size: 20px;
            }
            
            .header-icon {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            
            .summary-item {
                font-size: 13px;
            }
            
            .timer-display {
                font-size: 20px;
                padding: 8px 16px;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            .payment-card {
                background: #1e293b;
                color: #e2e8f0;
            }
            
            .payment-header {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            }
            
            .order-summary,
            .payment-footer {
                background: #334155;
                border-color: #475569;
            }
            
            .summary-header h3,
            .methods-header h3,
            .item-value {
                color: #e2e8f0;
            }
            
            .item-label {
                color: #94a3b8;
            }
            
            .method-item {
                background: #334155;
                border-color: #475569;
            }
            
            .method-name {
                color: #e2e8f0;
            }
            
            .loading-text {
                color: #e2e8f0;
            }
            
            .loading-subtext {
                color: #94a3b8;
            }
            
            .back-button {
                background: #334155;
                color: #e2e8f0;
                border-color: #475569;
            }
            
            .timer-display {
                background: #334155;
                border-color: #475569;
                color: #e2e8f0;
            }
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-card">
            <!-- Header -->
            <div class="payment-header">
                <div class="header-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Secure Payment Processing</h1>
                <p>Complete your purchase securely with Midtrans payment gateway</p>
            </div>

            <!-- Content -->
            <div class="payment-content">
                <!-- Countdown Timer -->
                <div class="countdown-timer">
                    <div class="timer-text">Complete payment within</div>
                    <div class="timer-display" id="countdown">15:00</div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <div class="summary-header">
                        <i class="fas fa-receipt"></i>
                        <h3>Order Summary</h3>
                    </div>
                    <div class="summary-item">
                        <span class="item-label">Order ID:</span>
                        <span class="item-value" id="orderId">#{{ session('order_id') ?? 'N/A' }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="item-label">Total Amount:</span>
                        <span class="item-value" id="orderAmount">Rp {{ number_format(session('order_amount') ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="item-label">Payment Status:</span>
                        <span class="item-value" style="color: var(--warning-color);">Pending</span>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="payment-methods">
                    <div class="methods-header">
                        <i class="fas fa-credit-card"></i>
                        <h3>Available Payment Methods</h3>
                    </div>
                    <div class="methods-grid">
                        <div class="method-item active">
                            <div class="method-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="method-name">QRIS</div>
                        </div>
                        <div class="method-item">
                            <div class="method-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="method-name">Bank Transfer</div>
                        </div>
                        <div class="method-item">
                            <div class="method-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="method-name">E-Wallet</div>
                        </div>
                        <div class="method-item">
                            <div class="method-icon">
                                <i class="fas fa-store"></i>
                            </div>
                            <div class="method-name">Retail Store</div>
                        </div>
                    </div>
                </div>

                <!-- Loading Animation -->
                <div class="loading-container" id="loadingContainer">
                    <div class="loading-spinner"></div>
                    <div class="loading-text">Preparing Secure Payment Gateway</div>
                    <div class="loading-subtext">
                        You will be redirected to Midtrans payment page shortly.
                        Please wait while we secure your transaction.
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="progress-container">
                    <div class="progress-bar"></div>
                </div>
            </div>

            <!-- Footer -->
            <div class="payment-footer">
                <div class="security-badges">
                    <div class="security-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>SSL Secured</span>
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-lock"></i>
                        <span>PCI DSS Compliant</span>
                    </div>
                    <div class="security-badge">
                        <i class="fas fa-user-shield"></i>
                        <span>Privacy Protected</span>
                    </div>
                </div>
                <p class="footer-text">
                    Your payment is processed securely by Midtrans. 
                    We do not store your payment details.
                </p>
            </div>
        </div>

        <!-- Back Button -->
        <div class="back-container">
            <a href="{{ route('pelanggan.checkout') }}" class="back-button" id="backButton">
                <i class="fas fa-arrow-left"></i>
                Back to Checkout
            </a>
        </div>

        <!-- Snap.js Container (Hidden but functional) -->
        <div class="snap-container">
            <script type="text/javascript"
                src="https://app.sandbox.midtrans.com/snap/snap.js"
                data-client-key="{{ $clientKey }}">
            </script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Show loading for 2 seconds before opening payment
                    setTimeout(() => {
                        window.snap.pay("{{ $snapToken }}", {
                            onSuccess: function (result) {
                                showPaymentStatus('success', result);
                            },
                            onPending: function (result) {
                                showPaymentStatus('pending', result);
                            },
                            onError: function (result) {
                                showPaymentStatus('error', result);
                            },
                            onClose: function () {
                                showPaymentStatus('closed', null);
                            }
                        });
                    }, 2000);
                });

                function showPaymentStatus(status, result) {
                    const messages = {
                        success: 'Payment successful! Redirecting to order page...',
                        pending: 'Payment pending. Please complete your payment.',
                        error: 'Payment failed. Please try again.',
                        closed: 'Payment window closed.'
                    };
                    
                    alert(messages[status]);
                    
                    // Redirect after showing message
                    setTimeout(() => {
                        window.location.href = "{{ route('pelanggan.orders.index') }}";
                    }, 1500);
                }

                // Countdown timer (15 minutes)
                let countdown = 15 * 60; // 15 minutes in seconds
                const countdownElement = document.getElementById('countdown');
                
                function updateCountdown() {
                    const minutes = Math.floor(countdown / 60);
                    const seconds = countdown % 60;
                    
                    countdownElement.textContent = 
                        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                    
                    if (countdown <= 0) {
                        clearInterval(timerInterval);
                        countdownElement.textContent = "00:00";
                        countdownElement.style.color = "var(--danger-color)";
                        
                        // Auto-close payment window if expired
                        setTimeout(() => {
                            alert('Payment session expired. Please try again.');
                            window.location.href = "{{ route('pelanggan.checkout') }}";
                        }, 1000);
                    }
                    
                    countdown--;
                }
                
                const timerInterval = setInterval(updateCountdown, 1000);
                
                // Simulate order data from session
                window.addEventListener('DOMContentLoaded', () => {
                    // You can fetch actual order data from your backend here
                    // For now, we'll use sample data
                    const orderId = document.getElementById('orderId');
                    const orderAmount = document.getElementById('orderAmount');
                    
                    // In real implementation, fetch from API
                    // orderId.textContent = '#ORDER123456';
                    // orderAmount.textContent = 'Rp 1.500.000';
                });
            </script>
        </div>
    </div>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Method selection
            const methodItems = document.querySelectorAll('.method-item');
            methodItems.forEach(item => {
                item.addEventListener('click', function() {
                    methodItems.forEach(m => m.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            // Simulate loading progress
            const loadingContainer = document.getElementById('loadingContainer');
            let dots = 0;
            const loadingText = loadingContainer.querySelector('.loading-text');
            const originalText = loadingText.textContent;
            
            const loadingInterval = setInterval(() => {
                dots = (dots + 1) % 4;
                loadingText.textContent = originalText + '.'.repeat(dots);
            }, 500);

            // Stop animation when leaving page
            window.addEventListener('beforeunload', () => {
                clearInterval(loadingInterval);
            });

            // Back button confirmation
            const backButton = document.getElementById('backButton');
            backButton.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to cancel this payment?')) {
                    e.preventDefault();
                }
            });

            // Auto-open payment after 3 seconds
            setTimeout(() => {
                const paymentButton = document.createElement('button');
                paymentButton.style.display = 'none';
                paymentButton.id = 'autoPaymentTrigger';
                document.body.appendChild(paymentButton);
            }, 3000);
        });
    </script>
</body>
</html>