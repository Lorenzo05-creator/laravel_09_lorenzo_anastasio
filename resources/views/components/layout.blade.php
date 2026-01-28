<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EliteBlog | Laravel</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root { --accent: #6366f1; --bg: #fdfdfd; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg); color: #1a1a1a; }
        
        .navbar { 
            background: rgba(255, 255, 255, 0.8) !important; 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .hero-gradient {
            background: radial-gradient(circle at 0% 0%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 100% 100%, rgba(168, 85, 247, 0.1) 0%, transparent 50%);
        }

        .card-custom {
            border: none;
            border-radius: 24px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.15);
        }

        .img-card { height: 220px; object-fit: cover; border-radius: 20px 20px 0 0; }
        .btn-main { background: var(--accent); color: white; border-radius: 12px; padding: 12px 28px; font-weight: 600; border: none; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="{{ route('homepage') }}">
                <span class="text-primary">E</span>liteBlog
            </a>
            <div class="ms-auto">
                <a href="{{ route('posts.index') }}" class="btn text-dark fw-semibold me-3">Esplora</a>
                <a href="{{ route('posts.create') }}" class="btn btn-main shadow">Scrivi un Post</a>
            </div>
        </div>
    </nav>

    <div class="hero-gradient">
        {{ $slot }}
    </div>

    <footer class="py-5 border-top mt-5 bg-white">
        <div class="container text-center">
            <p class="text-muted mb-0 fw-medium">© 2026 Progetto Laravel Elite. Design by Gemini.</p>
        </div>
    </footer>

</body>
</html>