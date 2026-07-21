<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRUE BEAUTY — Choisir son univers</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
            padding-bottom: 50px;
        }

        .header-section {
            padding: 60px 20px;
            text-align: center;
        }

        .selection-card {
            background: white;
            padding: 40px;
            border-radius: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .btn-femme {
            border: 2px solid var(--primary-pink);
            color: var(--primary-pink);
        }
        .btn-femme:hover { background: var(--primary-pink); color: white; }

        .btn-homme {
            border: 2px solid #00b4d8;
            color: #00b4d8;
        }
        .btn-homme:hover { background: #00b4d8; color: white; }

        @media (max-width: 576px) {
            .btn-lg { width: 100%; margin-bottom: 10px; }
            .d-flex { flex-direction: column; }
        }
    </style>
</head>
<body>

    <header class="header-section">
        <h1 class="fw-bold" style="color: var(--primary-pink);">TRUE BEAUTY</h1>
    </header>

    <div class="container">
        <div class="selection-card text-center">
            <img src="images/3 (3).PNG" class="img-fluid rounded mb-4" alt="Par où commencer ?" style="max-width: 300px;">
            
            <h2 class="mb-4 fw-bold">Par où commencer votre aventure ?</h2>
            <p class="text-muted mb-5">Choisissez votre univers pour découvrir nos produits adaptés.</p>
            
            <div class="d-flex justify-content-center gap-3">
                <a href="hommes.php" class="btn btn-lg btn-homme px-5">
                    <i class="bi bi-gender-male"></i> Section Homme
                </a>
				<a href="femmes.php" class="btn btn-lg btn-femme px-5">
                    <i class="bi bi-gender-female"></i> Section Femme
                </a>
            </div>

            <div class="mt-5">
                <a href="Presentation.php" class="text-decoration-none text-secondary">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>
        </div>
    </div>

</body>
</html>