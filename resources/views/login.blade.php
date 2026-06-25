<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>GoldenAccess | Premium Login</title>
    
    <!-- Bootstrap 5 CSS (minimal, only grid & utilities) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: elegant serif + modern sans -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,500&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0a0a0a; /* deep black base */
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* override container-fluid padding to avoid unwanted gaps */
        .container-fluid {
            padding-left: 0;
            padding-right: 0;
            overflow: hidden;
        }

        /* ========= LEFT SECTION: Black & Gold Elegance ========= */
        .left-section {
            background: #000000;  /* true black background */
            position: relative;
            padding: 2rem 3rem;
            transition: all 0.25s ease;
        }

        /* Gold metallic touch on left border (subtle) */
        .left-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #D4AF37 0%, #FFD966 40%, #B8860B 100%);
            opacity: 0.8;
        }

        /* LOGO WRAPPER — gold accent */
        .loginLogo-wrapper {
            position: absolute;
            top: 32px;
            right: 40px;
            z-index: 10;
        }

        .loginLogo {
            max-height: 52px;
            width: auto;
            filter: drop-shadow(0 2px 8px rgba(212, 175, 55, 0.2));
            transition: transform 0.2s ease;
        }

        .loginLogo:hover {
            transform: scale(1.02);
        }

        /* form box central */
        .form-box {
            max-width: 460px;
            width: 100%;
            margin: 0 auto;
            padding: 1rem 0.5rem;
        }

        /* headings with gold flair */
        .form-box h2 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 3.4rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #FFFFFF 20%, #E4C580 60%, #D4AF37 90%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 0.5rem;
        }

        .form-box p {
            font-size: 1.1rem;
            color: #b9b9b9;
            font-weight: 400;
            border-left: 2px solid #D4AF37;
            padding-left: 1rem;
            margin-bottom: 2rem;
        }

        /* form labels: light gold */
        .form-label {
            color: #E5D5A8;
            font-weight: 600;
            letter-spacing: 0.3px;
            margin-bottom: 8px;
            font-size: 0.95rem;
            text-transform: uppercase;
            display: inline-block;
        }

        /* input fields — dark theme, gold borders on focus */
        .form-control {
            background: #111111;
            border: 1px solid #2c2c2c;
            border-radius: 14px;
            padding: 12px 18px;
            font-size: 1rem;
            color: #f0f0f0;
            transition: all 0.25s ease;
            box-shadow: none;
        }

        .form-control:focus {
            background: #181818;
            border-color: #D4AF37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.25);
            outline: none;
            color: white;
        }

        .form-control::placeholder {
            color: #5a5a5a;
            font-weight: 400;
            font-size: 0.9rem;
        }

        /* Login button — gold gradient with black shine */
        .btn-login {
            background: linear-gradient(105deg, #B8860B 0%, #D4AF37 45%, #F3E5AB 100%);
            border: none;
            border-radius: 40px;
            padding: 14px 10px;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 1px;
            color: #0a0a0a;
            margin-top: 20px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 6px 14px rgba(0,0,0,0.3), 0 0 0 1px rgba(212, 175, 55, 0.3) inset;
        }

        .btn-login:hover {
            background: linear-gradient(105deg, #D4AF37 0%, #F5E6A3 50%, #D4AF37 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(0, 0, 0, 0.4), 0 0 0 1px #FFDF8C inset;
            color: black;
        }

        /* Alert custom style (golden/black) */
        .alert-danger {
            background-color: #1e1a0c;
            border-left: 5px solid #D4AF37;
            color: #FFE4A3;
            border-radius: 14px;
            font-weight: 500;
            margin-top: 18px;
        }

        /* extra micro-interaction */
        .btn-login:active {
            transform: translateY(1px);
        }

        /* right side: opulent gold-black imagery */
        .right-section {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            background: #050505;
        }

        .right-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.92;
            transition: transform 0.6s ease;
        }

        .right-section:hover img {
            transform: scale(1.02);
        }

        .loginOverlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 40%, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.75) 100%);
            mix-blend-mode: multiply;
            pointer-events: none;
        }

        /* decorative gold line on right section overlay */
        .right-section::after {
            content: '';
            position: absolute;
            bottom: 12%;
            left: 8%;
            width: 120px;
            height: 3px;
            background: linear-gradient(90deg, #D4AF37, #FFD966, #D4AF37);
            border-radius: 4px;
            z-index: 2;
            opacity: 0.7;
        }

        /* responsive adjustments */
        @media (max-width: 767px) {
            .left-section {
                padding: 2rem 1.5rem;
            }
            .form-box h2 {
                font-size: 2.5rem;
            }
            .loginLogo-wrapper {
                top: 20px;
                right: 24px;
            }
            .loginLogo {
                max-height: 42px;
            }
            .right-section {
                display: none;
            }
            .form-box {
                margin-top: 20px;
            }
        }

        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }
        ::-webkit-scrollbar-thumb {
            background: #D4AF37;
            border-radius: 8px;
        }

        a {
            color: #D4AF37;
            text-decoration: none;
        }
        a:hover {
            color: #FFE087;
        }

        .input-icon-prepend {
            position: relative;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row vh-100 g-0">

        <!-- LEFT COLUMN: LOGIN FORM - Black & Gold Design -->
        <div class="col-md-6 d-flex align-items-start justify-content-center left-section">
            
            <!-- Top-right logo with gold elegance -->
            <div class="loginLogo-wrapper">
                <img src="{{ asset('images/logo.png') }}" class="loginLogo" alt="GoldenLogo" onerror="this.onerror=null;this.src='https://placehold.co/200x60/0a0a0a/D4AF37?text=GOLD&font=playfair';">
            </div>

            <div class="form-box">
                <br>
                <br>
                <h2 class="fs-1 fw-bold mt-5">Welcome back</h2>
                <p class="fs-5">Please Login Your Account</p>

                <!-- Login form simulation (with route placeholders) -->
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <!-- Email field -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="fas fa-envelope me-2" style="color:#D4AF37; font-size:0.9rem;"></i> Email address</label>
                        <input type="email" class="form-control" name="email" placeholder="alex@premium.com" value="">
                    </div>

                    <!-- Password field with gold focus -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><i class="fas fa-lock me-2" style="color:#D4AF37;"></i> Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <!-- Example error message (dynamic, only shows if session error exists) -->
                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2" style="color:#D4AF37;"></i> {{ session('error') }}
                        </div>
                    @endif


                    <button type="submit" class="btn btn-login w-100">
                        <i class="fas fa-gem me-2"></i> Login to access
                    </button>
                </form>

                <!-- Extra decorative line & sign-up prompt (gold accent) -->
                <div class="mt-5 text-center">
                    <div class="position-relative">
                        <hr class="opacity-25" style="background: #D4AF37; height:1px;">
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Dramatic Black & Gold Imagery -->
        <div class="col-md-6 p-0 right-section d-none d-md-block position-relative">
            <!-- dynamic image (use loginBG.png if exists, but fallback to opulent gold abstract) -->
            <img src="images/loginBG.png" alt="luxury golden background" onerror="this.onerror=null; this.src='https://placehold.co/1400x1000/1A1205/D4AF37?text=LUXURY+GOLD+EDITION&font=playfair';">
            <div class="loginOverlay"></div>
            
            <!-- Gold ornamental text (optional overlay message) -->
            <div class="position-absolute bottom-0 start-0 p-4 mb-4" style="z-index: 15; max-width: 85%;">
                <div class="gold-quote">
                    <i class="fas fa-crown" style="color:#D4AF37; font-size: 2rem; opacity: 0.7;"></i>
                    <p class="mt-2 mb-0" style="font-family:'Cormorant Garamond', serif; font-size:1.2rem; color:#f3e5c2; letter-spacing:1px; font-weight:600;">MCCC IT SOLUTIONS</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- optional bootstrap JS for any dynamic behavior (but no needed) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- simulate minor client-side effect: ensures all placeholders with gold glow -->
<script>
    (function() {
        // optional: add gold shimmer effect on focus for any inputs.
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', (e) => {
                e.target.style.transition = '0.2s';
            });
            input.addEventListener('blur', () => {});
        });
        // no extra intrusive code — just maintaining brand consistency
        console.log("Black & Gold Edition — login page ready");
    })();
</script>

</body>
</html>