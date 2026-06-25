<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>TechFlow System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding-bottom: 80px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0f0f0f;
            color: #fff;
        }

        /* MAIN CONTENT */
        .main-content {
            padding-bottom: 20px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* BOTTOM NAVIGATION - MODERN GLASS DESIGN */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(26, 26, 26, 0.95);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-around;
            align-items: center;
            z-index: 9999;
            padding: 8px 0 12px;
            box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .bottom-nav a {
            text-decoration: none;
            color: #888;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            flex: 1;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            padding: 6px 0;
            letter-spacing: 0.3px;
        }

        .bottom-nav a i {
            display: block;
            font-size: 24px;
            margin-bottom: 4px;
            transition: all 0.3s ease;
        }

        .bottom-nav a span {
            font-size: 11px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        /* HOVER EFFECT */
        .bottom-nav a:hover {
            color: #D4AF37;
            transform: translateY(-2px);
        }

        .bottom-nav a:hover i {
            transform: translateY(-2px);
        }

        /* ACTIVE STATE */
        .bottom-nav a.active {
            color: #D4AF37;
            position: relative;
        }

        .bottom-nav a.active::before {
            content: '';
            position: absolute;
            top: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 3px;
            background: linear-gradient(90deg, #c6b718, #dfe205);
            border-radius: 3px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                width: 0;
                opacity: 0;
            }
            to {
                width: 30px;
                opacity: 1;
            }
        }

        .bottom-nav a.active i {
            transform: translateY(-2px);
            filter: drop-shadow(0 2px 4px #b28d15;);
        }

        /* CUSTOM SCROLLBAR */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }

        ::-webkit-scrollbar-thumb {
            background: #2a2a2a;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #D4AF37;
        }

        /* CONTAINER CUSTOMIZATION */
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 576px) {
            .bottom-nav a i {
                font-size: 22px;
            }
            
            .bottom-nav a span {
                font-size: 10px;
            }
            
            .bottom-nav {
                padding: 6px 0 10px;
            }
        }

        /* TABLET AND ABOVE */
        @media (min-width: 768px) {
            .bottom-nav {
                max-width: 500px;
                left: 50%;
                transform: translateX(-50%);
                border-radius: 20px 20px 0 0;
                bottom: 10px;
                width: 90%;
            }
            
            body {
                padding-bottom: 90px;
            }
        }

        /* ACTIVE RIPPLE EFFECT */
        .bottom-nav a:active {
            transform: scale(0.95);
        }

        /* BADGE NOTIFICATION (optional) */
        .nav-badge {
            position: relative;
        }
        
        .nav-badge .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff3b30;
            color: white;
            font-size: 9px;
            padding: 2px 5px;
            border-radius: 10px;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <!-- PAGE CONTENT -->
    <div class="container mt-3 main-content">
        @yield('content')
    </div>

    <!-- MODERN BOTTOM NAVIGATION -->
    <div class="bottom-nav">
        <a href="{{ route('install') }}" class="{{ request()->routeIs('install') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i>
            <span>Install</span>
        </a>

        <a href="{{ route('technical') }}" class="{{ request()->routeIs('technical') ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span>Technical</span>
        </a>

        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">
            <i class="bi bi-person-fill"></i>
            <span>Profile</span>
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add smooth active state transition
        document.querySelectorAll('.bottom-nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Remove active class from all
                document.querySelectorAll('.bottom-nav a').forEach(l => {
                    l.classList.remove('active');
                });
                // Add active class to clicked
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>