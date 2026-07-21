<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRUE BEAUTY — Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --soft-pink: #FFDEE9;
            --neon-glow: #FF85A2;
            --white: #FFFFFF;
        }

        body {
            background-color: var(--soft-pink);
            color: #4a4a4a;
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow-x: hidden;
        }

        .hero-public {
            padding: 40px 20px;
            text-align: center;
            max-width: 700px;
            width: 100%;
        }

        .hero-title { 
            font-weight: 800; 
            font-size: 3.5rem; 
            color: var(--primary-pink); 
            margin-bottom: 10px;
            text-shadow: 0 0 15px rgba(255, 107, 157, 0.3);
        }

        .hero-subtitle { font-size: 1.2rem; color: #888; margin-bottom: 40px; }

        .hero-photo-wrapper {
            width: 250px;
            height: 250px;
            margin: 0 auto 40px auto;
            border-radius: 50%;
            padding: 8px;
            background: linear-gradient(135deg, var(--primary-pink), #ff9ebf);
            box-shadow: 0 20px 40px rgba(255, 107, 157, 0.3);
            transition: transform 0.8s ease-in-out;
        }

        .hero-photo-container {
            width: 100%; height: 100%;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid var(--white);
        }

        .hero-photo-container img { width: 100%; height: 100%; object-fit: cover; }

        .btn-ouvrir {
            background: var(--primary-pink);
            color: white;
            padding: 18px 60px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.3rem;
            border: none;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 10px 20px rgba(255, 107, 157, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .zooming { transform: scale(3); opacity: 0; }

        @media (max-width: 576px) {
            .hero-title { font-size: 2.5rem !important; }
        }
    </style>
</head>
<body>

<main class="hero-public">
    <h1 class="hero-title">TRUE BEAUTY</h1>
    <p class="hero-subtitle">Révélez votre éclat intérieur</p>

    <div class="hero-photo-wrapper" id="photo-wrapper">
        <div class="hero-photo-container">
            <img src="images/12 (2).PNG" alt="True Beauty">
        </div>
    </div>

    <a href="Presentation.php" id="btn-ouvrir" class="btn-ouvrir">
        ENTRER
    </a>
</main>

<script>
    document.getElementById('btn-ouvrir').addEventListener('click', function(e) {
        e.preventDefault();
        const photo = document.getElementById('photo-wrapper');
        const url = this.getAttribute('href');
        
        photo.classList.add('zooming');
        
        setTimeout(function() {
            window.location.href = url;
        }, 700);
    });
</script>

</body>
</html>