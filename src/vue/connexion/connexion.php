<div class="columns is-centered mt-6">
    <div class="column is-half-tablet is-one-third-desktop">
        <h1 class="title has-text-centered mb-5">Connexion</h1>

        <div class="box">
            <form action="controleurFrontal.php?action=traiterConnexion&controleur=authentification" method="POST">
                <div class="field">
                    <label class="label">Adresse email</label>
                    <div class="control has-icons-left">
                        <label>
                            <input class="input" type="email" name="email" placeholder="prenom.nom@etu.umontpellier.fr" required>
                        </label>
                        <span class="icon is-small is-left">
                            <i class="fas fa-envelope"></i>
                        </span>
                    </div>
                </div>

                <div class="field">
                    <label class="label">Mot de passe</label>
                    <div class="control has-icons-left">
                        <label>
                            <input class="input" type="password" name="motDePasse" placeholder="********" required>
                        </label>
                        <span class="icon is-small is-left">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                </div>

                <div class="field mt-5">
                    <div class="control">
                        <button class="button is-primary is-fullwidth" type="submit">
                            Se connecter
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>