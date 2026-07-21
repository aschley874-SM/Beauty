<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRUE BEAUTY — Bienvenue</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-pink: #FF6B9D;
            --soft-pink: #FFDEE9;
            --text-dark: #333;
        }

        body {
            background-color: var(--soft-pink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
        }

.hero-section {
    min-height: 15vh; /* La section prend 60% au lieu de 100% */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 50px 20px;
}

        .hero-title { font-weight: 800; font-size: 3.5rem; color: var(--primary-pink); }

        .warm-section {
            background: white;
            padding: 80px 20px;
            border-top-left-radius: 50px;
            border-top-right-radius: 50px;
        }

        .img-transformation {
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            width: 100%;
        }

        .btn-discover {
            background: var(--primary-pink);
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-discover:hover { background: #ff4786; color: white; transform: translateY(-5px); }

        /* Media Query unique et fusionnée */
        @media (max-width: 576px) {
            .hero-title { font-size: 2rem !important; }
            
            .warm-section { padding: 40px 20px; }
            
            .img-transformation {
                max-width: 80%;
                margin: 0 auto;
                display: block;
            }
        }
    </style>
</head>
<body>

<main class="hero-section" style="position: relative;">
    <div style="position: absolute; top: 20px; right: 20px;" class="d-flex gap-2">
<a href="stats.php" class="btn rounded-pill px-4" style="background-color: #FF6B9D; color: white;">
    <i class="bi bi-graph-up"></i>Tableau
</a>

    <?php if(isset($_SESSION['idUtilisateur'])): ?>
        <a href="profil.php" class="btn btn-outline-light rounded-pill px-4">Mon Profil</a>
    <?php else: ?>
        <a href="connexion.php" class="btn btn-outline-light rounded-pill px-4">Connexion</a>
    <?php endif; ?>
</div>

    <div class="text-center">
        <h1 class="hero-title">TRUE BEAUTY</h1>
        <p class="fs-4 text-secondary">Révélez votre éclat intérieur.</p>
    </div>
</main>

    <section class="warm-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-5 mb-md-0">
                    <img src="images/2(2).PNG" class="img-transformation" alt="Transformation True Beauty">
                </div>
                
                <div class="col-md-6 ps-md-5">
                    <h2 class="display-5 fw-bold text-dark mb-4">La beauté est un art que vous maîtrisez.</h2>
                    <p class="lead text-muted mb-4">
                        Parce que chaque détail compte, nous sommes là pour vous accompagner dans votre éclat quotidien. 
                        Que vous cherchiez à révéler votre style unique ou à explorer de nouvelles facettes de vous-même, 
                        vous trouverez ici les produits qui changent tout.
                    </p>
                    <p class="mb-4"><strong>TRUE BEAUTY</strong>, c'est bien plus qu'une boutique : c'est votre partenaire de confiance pour vous sentir bien, tout simplement.</p>
                    <div class="d-flex align-items-center mt-4">
                    <a href="tous_oeuvres.php" class="btn-discover">Découvrir nos sélections</a>
                    <a href="index.php" class="btn btn-outline-secondary ms-3">Retour à l'accueil</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>
</html>