<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JM Delgado | Ingeniero de Sistemas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0a1620 0%, #0d1f2d 50%, #0a1620 100%);
            color: #e2e8f0;
            overflow-x: hidden;
        }
        
        /* Fondo animado cálido */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background: radial-gradient(circle at 20% 50%, rgba(15, 52, 96, 0.4) 0%, rgba(10, 22, 40, 0.95) 100%);
        }
        
        .grid-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-image: 
                linear-gradient(rgba(56, 189, 248, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: gridMove 20s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(40px, 40px); }
        }
        
        /* Navbar premium */
        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            z-index: 1000;
            background: rgba(10, 30, 45, 0.85);
            backdrop-filter: blur(20px);
            border-radius: 80px;
            border: 1px solid rgba(56, 189, 248, 0.2);
            transition: all 0.3s ease;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        
        .navbar.scrolled {
            top: 10px;
            background: rgba(6, 20, 30, 0.95);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        
        /* Logo tipo icono JM */
        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.4rem;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(56, 189, 248, 0.3);
        }
        
        .logo-icon:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(56, 189, 248, 0.5);
        }
        
        .nav-link {
            position: relative;
            font-weight: 500;
            font-size: 0.9rem;
            color: #cbd5e1;
            transition: color 0.3s ease;
            letter-spacing: 0.3px;
        }
        
        .nav-link:hover {
            color: #38bdf8;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #38bdf8, #0ea5e9);
            transition: width 0.3s ease;
            border-radius: 2px;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        /* Botones */
        .btn-primary {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
        }
        
        .btn-outline {
            border: 1.5px solid #38bdf8;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: rgba(56, 189, 248, 0.1);
            transform: translateY(-2px);
            border-color: #7dd3fc;
        }
        
        /* Cards alternadas */
        .card-white {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(203, 213, 225, 0.3);
            transition: all 0.3s ease;
        }
        
        .card-white:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.15);
            border-color: #38bdf8;
        }
        
        .card-dark {
            background: rgba(15, 35, 50, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(56, 189, 248, 0.15);
            transition: all 0.3s ease;
        }
        
        .card-dark:hover {
            transform: translateY(-4px);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.3);
        }
        
        /* Secciones */
        .section-white {
            background: linear-gradient(to bottom, #f8fafc, #f1f5f9);
            position: relative;
        }
        
        .section-dark {
            background: linear-gradient(135deg, #0a1620, #0d1f2d);
            position: relative;
        }
        
        /* Títulos */
        .section-title-white {
            font-size: 2.2rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
        }
        
        .section-title-dark {
            font-size: 2.2rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }
        
        @media (max-width: 768px) {
            .section-title-white, .section-title-dark {
                font-size: 1.8rem;
            }
            .navbar {
                width: 95%;
                padding: 0 1rem;
            }
        }
        
        /* Animaciones */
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
        
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0d1f2d;
        }
        ::-webkit-scrollbar-thumb {
            background: #0ea5e9;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="animated-bg"></div>
    <div class="grid-pattern"></div>
    
    <!-- Navbar moderno con icono JM -->
    <nav class="navbar" id="navbar">
        <div class="flex justify-between items-center px-5 py-2">
            <a href="#inicio" class="logo-icon flex items-center justify-center">
                <span>JM</span>
            </a>
            <div class="hidden md:flex space-x-7">
                <a href="#inicio" class="nav-link">Inicio</a>
                <a href="#experiencia" class="nav-link">Experiencia</a>
                <a href="#habilidades" class="nav-link">Habilidades</a>
                <a href="#proyectos" class="nav-link">Proyectos</a>
                <a href="#certificaciones" class="nav-link">Certificaciones</a>
                <a href="#educacion" class="nav-link">Educación</a>
            </div>
            <button onclick="openContactModal()" class="px-4 py-2 bg-gradient-to-r from-sky-500 to-blue-600 rounded-full text-white text-sm font-semibold hover:shadow-lg transition">
                <i class="fas fa-paper-plane mr-1"></i> Contacto
            </button>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script>
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
        
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>