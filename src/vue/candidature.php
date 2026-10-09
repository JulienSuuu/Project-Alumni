<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Candidature Spontanée</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">
</head>
<body>
<section class="section">
    <div class="container is-max-desktop">
        <h1 class="title has-text-centered">Candidature Spontanée - Alumni IUT</h1>
        <div class="box">
            <form action="" method="POST" enctype="multipart/form-data">

                <!-- Ligne 1 : Nom et Prénom -->
                <div class="columns">
                    <div class="column">
                        <div class="field">
                            <label class="label">Nom</label>
                            <div class="control">
                                <input class="input" type="text" name="nom" placeholder="Votre nom" required>
                            </div>
                        </div>
                    </div>

                    <div class="column">
                        <div class="field">
                            <label class="label">Prénom</label>
                            <div class="control">
                                <input class="input" type="text" name="prenom" placeholder="Votre prénom" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ligne 2 : Email -->
                <div class="field">
                    <label class="label">Adresse email</label>
                    <div class="control">
                        <input class="input" type="email" name="email" placeholder="exemple@etu.umontpellier.fr" required>
                    </div>
                </div>

                <!-- Ligne 3 : CV (Fichier) -->
                <div class="field">
                    <label class="label">Curriculum Vitae (PDF)</label>
                    <div class="control">
                        <div class="file has-name is-fullwidth">
                            <label class="file-label">
                                <input class="file-input" type="file" name="cv" accept=".pdf" required>
                                <span class="file-cta">
                        <span class="file-label">Choisir un fichier…</span>
                    </span>
                                <span class="file-name">Aucun fichier sélectionné</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Ligne 4 Lettre de motivation -->
                <div class="field">
                    <label class="label">Lettre de motivation</label>
                    <div class="control">
                        <textarea class="textarea" name="motivation" placeholder="Expliquez vos motivations en quelques mots..." required></textarea>
                    </div>
                </div>

                <!-- Ligne 5 : Bouton d'envoi -->
                <div class="field mt-5">
                    <div class="control">
                        <button class="button is-primary is-fullwidth" type="submit">
                            Envoyer ma candidature
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</section>
</body>
</html>
