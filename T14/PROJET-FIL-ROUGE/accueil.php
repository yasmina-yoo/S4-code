
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventFlow - Accueil</title>
    <link rel="stylesheet" href="css/accueil.css">
</head>
<body>

    <header>
        <div class="logo">▢ EventFlow</div>

        <nav>
            <a href="accueil.html">Accueil</a>
            <a href="evenements.html">Événements</a>
            <a href="apropos.html">À propos</a>
        </nav>

        <div >
            <a href="#" class="login">Se connecter</a>
            <a href="#" class="signup">S'inscrire</a>
        </div>
    </header>

    <section class="hero">
        <div class="hero-text">
            <span>Bienvenue sur EventFlow</span>
            <h1>Créez et gérez des <br>
                <strong>événements</strong> avec inscriptions
            </h1>
            <p>Trouvez des événements qui vous inspirent,
                inscrivez-vous en quelques clics et vivez
                des expériences uniques.</p>
            <a href="#" class="discover">Découvrir les événements →</a>
        </div>

        <img src="image/EVENT.png" alt="Événements">
    </section>

    <section class="events">
        <h2>Événements populaires</h2>

        <div class="cards">

             <?php foreach ($evenements as $evenement):?>

            <div class="card">
                <img src= "<?=htmlspecialchars($evenement['image']) ?>" alt="Événement">
                <h3>
                    <?= htmlspecialchars($evenement ['titre'])?>
                </h3>
                <p> 
                    <?= htmlspecialchars($evenement ['date'])?>
                </p>
                <p> 
                    <?= htmlspecialchars($evenement ['ville'])?>
                </p>
                <?php if ($evenement['disponible'] == true ):?>
                <a href="<?= htmlspecialchars($evenement ['deatil'])?>">Voir les détails →</a>
                <?php else :?>
                    <a href="#"> Inscriptions terminées</a>

                    <?php endif ; ?>
            </div>
               <?php endforeach ;?>

        </div>
    </section>

    <section class="steps">
        <h2>Comment ça marche ?</h2>
        <p>En quelques étapes simples, trouvez et participez à vos événements préférés.</p>

        <div class="step-list">
            <div>
                <h3>⌕</h3>
                <h4>Recherchez un événement</h4>
                <p>Parcourez notre sélection d'événements.</p>
            </div>

            <div>
                <h3>♙</h3>
                <h4>Inscrivez-vous</h4>
                <p>Remplissez le formulaire d'inscription.</p>
            </div>

            <div>
                <h3>▣</h3>
                <h4>Participez</h4>
                <p>Recevez votre confirmation et profitez !</p>
            </div>
        </div>
    </section>

    <footer>
        <div class="logo">▢ EventFlow</div>
        <nav>
            <a href="accueil.html">Accueil</a>
            <a href="evenements.html">Événements</a>
            <a href="apropos.html">À propos</a>
            <a href="contact.html">Contact</a>
        </nav>
        <p>© 2025 EventFlow. Tous droits réservés.</p>
    </footer>

</body>
</html>
