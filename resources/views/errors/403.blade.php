<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès refusé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
    <div class="text-center">
        <div style="font-size:6rem">🚫</div>
        <h1 class="display-1 fw-bold text-danger">403</h1>
        <h3 class="mb-3">Accès refusé</h3>
        <p class="text-muted">Vous n'avez pas les permissions pour accéder à cette page.</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary me-2">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
            <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
        </a>
    </div>
</body>
</html>