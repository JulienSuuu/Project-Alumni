<head>
    <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css"
    >
</head>

<h1 class="title has-text-centered mb-5">Gestion des comptes</h1>
<div id="listeUtilisateur" class="content">

</div>

<script>
let listeUtilisateur = ['mec1','mec2','moi','ta famille','Petru','Mathis','Matys'];
let userBalise = document.getElementById("listeUtilisateur");
for(const user of listeUtilisateur){
    let nouvelUtilisateur = document.createElement("li");
    let button = document.createElement("button");
    button.textContent=user;

    button.onclick = function(){window.location.href = `controleurFrontal.php?action=afficherCompteUtilisateur&controleur=administrateur&login=${user}`}
    nouvelUtilisateur.appendChild(button);
    userBalise.appendChild(nouvelUtilisateur);
}
</script>

<style>
    button {
        padding: 8px 16px;
        background: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
</style>