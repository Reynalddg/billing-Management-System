<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Statement of Account</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
          .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 5px;
        }
        
        .logo {
            max-width: 80px;
            max-height: 80px;
            margin-bottom: 10px;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .company-address {
            font-size: 10px;
            margin-bottom: 3px;
        }
        
        .company-contact {
            font-size: 9px;
            color: #555;
        }
        
        .statement-title {
            font-size: 16px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            text-decoration: underline;
        }

        /* CLIENT INFO - LEFT ALIGNED */
        .client-info {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            text-align: left;
        }
        
        .client-name {
            font-weight: bold;
            margin-bottom: 5px;
            margin-left: 120px;
        }

        .account-number{
            margin-left: 120px;
        }
        
        .client-address {
            margin-bottom: 3px;
            margin-left: 120px;
        }
        
        .plan-info {
            font-weight: bold;
            margin-top: 5px;
            margin-left: 120px;
        }
        
        /* BILLING INFO - CENTERED */
        .billing-info {
            margin: 20px auto;
            width: 100%;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
            width: 100%;
            justify-content: flex-start;
        }
        
        .info-label {
            width: 180px;
            font-weight: bold;
            text-align: left;
        }

        .info-title {
            width: 180px;
            font-weight: bold;
            margin-left: 170px;
            font-size: 10px;
        }
        
        .info-value {
            flex: 1;
            text-align: left;
        }
        
        /* BILLING SUMMARY - CENTERED */
        .billing-summary {
            margin: 20px auto;
            border: 1px solid #ddd;
            width: 100%;
            max-width: 450px;
        }
        
        .summary-row {
            display: flex;
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            justify-content: space-between;
        }
        
        .summary-label {
            font-weight: bold;
            text-align: left;
        }
        
        .summary-value {
            text-align: right;
            font-weight: normal;
        }
        
        .amount-due {
            background-color: #f0f0f0;
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #000;
            text-align: center
        }
        
        .amount-due .summary-label,
        .amount-due .summary-value {
            font-weight: bold;
        }

        .sum
        
        .amount-due .summary-value {
            font-size: 16px;
            color: #d00;
        }
        
        /* WARNING - CENTERED */
        .warning {
            margin-top: 30px;
            text-align: center;
            font-style: italic;
            color: #ff0000;
            font-weight: bold;
        }
        
        /* FOOTER - CENTERED */
        .footer-note {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            font-style: italic;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        table {
            width: 100%;
        }
        
        @media print {
            body {
                padding: 0;
                margin: 0;
            }
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER - LEFT ALIGNED -->
        <div class="header">
            <div class="logo-container">
                @php
                    $logoPath = public_path('images/loginLogo.png');
                    $logoExists = file_exists($logoPath);
                @endphp
                
                @if($logoExists)
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" class="logo" alt="Company Logo">
                @else
                    @if(file_exists(public_path('images/loginLogo.png')))
                        <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/logo.jpg'))) }}" class="logo" alt="Company Logo">
                    @elseif(file_exists(public_path('images/logo.jpeg')))
                        <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/logo.jpeg'))) }}" class="logo" alt="Company Logo">
                    @elseif(file_exists(public_path('images/logo.webp')))
                        <img src="data:image/webp;base64,{{ base64_encode(file_get_contents(public_path('images/logo.webp'))) }}" class="logo" alt="Company Logo">
                    @endif
                @endif
            </div>
            <div class="company-name">MCCC IT Solutions</div>
            <div class="company-address">ROAD 2 VILLA RUFINA, PAG ASA TALAVERA, NUEVA ECIJA</div>
            <div class="company-contact">Phone: (044) 6002130, (044) 9400578, (044) 9409512</div>
            <div class="company-contact">CP No. 09269000019, 09750688880 / Email: mcccitsolutions@gmail.com</div>
        </div>
        
        <!-- TITLE - CENTERED -->
        <div class="statement-title">STATEMENT OF ACCOUNT</div>
        
        <!-- CLIENT INFO - LEFT ALIGNED -->
        <div class="client-info">
            <div class="account-number"><strong>Account Number:</strong> {{ $accountNumber }}</div>
            <div class="client-name"><strong>Client: {{ strtoupper($client->fullname) }}</strong></div>
            <div class="client-address">Address: {{ $client->address }}</div>
            <div class="plan-info"><strong>PLAN:</strong> {{ $planName }}</div>
        </div>
        
        <!-- BILLING INFO - CENTERED -->
        <div class="billing-info">
            <div class="info-row">
                <div class="info-title">===BILLING INFORMATION ===</div>
                <div class="info-value"></div>
            </div>
            <div class="info-row">
                <div class="info-label">PERIOD COVERED:</div>
                <div class="info-value">{{ $periodCovered }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">BILL DUE DATE:</div>
                <div class="info-value">{{ $dueDate }}</div>
            </div>
        </div>
        
        <!-- BILLING SUMMARY - CENTERED -->
        <div class="billing-summary">
            <div class="summary-row">
                <div class="info-title">===BILLING SUMMARY ===</div>
                <div class="summary-value"></div>
            </div>
            <div class="summary-row">
                <div class="summary-label">CURRENT BILL</div>
                <div class="summary-value">{{ $currentBill }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">PREVIOUS BILL</div>
                <div class="summary-value">{{ $previousBill }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">LAST PAYMENT</div>
                <div class="summary-value">{{ $lastPayment }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">ADVANCE PAYMENT</div>
                <div class="summary-value">{{ $advancePayment }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-label">ADJUSTMENT</div>
                <div class="summary-value">{{ $adjustment }}</div>
            </div>
            <div class="summary-row amount-due">
                <div class="summary-label">AMOUNT DUE</div>
                <div class="summary-value">{{ $currentBill }}</div>
            </div>
        </div>
        
        <!-- WARNING - CENTERED -->
        <div class="warning">
            Please pay immediately to avoid disconnection
        </div>
        
        <!-- FOOTER - CENTERED -->
        <div class="footer-note">
            ===THIS IS NOT AN OFFICIAL RECEIPT ===
        </div>
    </div>
</body>
</html>