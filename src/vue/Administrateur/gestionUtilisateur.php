<h1 class="title has-text-centered mb-5">Gestion des comptes</h1>
<body class="is-flex">
    <div id="listeUtilisateur" class="column is-fullheight">

    </div>
    <div id="buttonContainer" class="columns is-fixed-bottom">
        <div id="leftButton" class="column is-left">
        </div>
        <div id="rightButton" class="column is-right">
        </div>
    </div>
</body>
<script>
let listeUtilisateur = ['mec1','mec2','moi','ta famille','Petru','Mathis','Matys','rdm','kdkdk','legars','ish','autre','mec1','mec2','moi','ta famille','Petru','Mathis','Matys','rdm','kdkdk','legars','ish','autre'];
let userBalise = document.getElementById("listeUtilisateur");
let leftButtonContainer = document.getElementById("leftButton");
let rightButtonContainer = document.getElementById("rightButton");
// permet d'afficher les utilisatateurs 10 par 10 et d"éviter d'afficher tout en même temps
let pageActuel=0;
let tailleListeUtilisateur =listeUtilisateur.length;
function changementDePage(directionChangement){
    pageActuel+=directionChangement;
    afficherUser(pageActuel);
}
//fonction qui vide la liste, la rerempli et créée des boutons
function afficherUser(page){
    userBalise.replaceChildren();
    leftButtonContainer.replaceChildren();
    rightButtonContainer.replaceChildren();
    for(let i = page;i<page+10 && 10*page+i<tailleListeUtilisateur;i++){
        let user = listeUtilisateur[page*10+i];
        let nouvelUtilisateur = document.createElement("li");
        let button = document.createElement("button");
        button.classList.add("button");
        button.classList.add("is-size-4");
        button.textContent=user;
        button.onclick = function(){window.location.href = `controleurFrontal.php?action=afficherCompteUtilisateur&controleur=administrateur&login=${user}`}
        nouvelUtilisateur.appendChild(button);
        userBalise.appendChild(nouvelUtilisateur);
    }
    if(page<Math.trunc(tailleListeUtilisateur/10)){
        let rightButton = document.createElement("button");
        rightButton.onclick = () => changementDePage(1);
        rightButton.textContent = "suivant";
        rightButton.classList.add("button");
        rightButton.classList.add("is-right");
        rightButtonContainer.appendChild(rightButton)

    }
    if(page>0){
        let leftButton = document.createElement("button");
        leftButton.onclick = () => changementDePage(-1);
        leftButton.textContent = "précédent";
        leftButton.classList.add("button");
        leftButton.classList.add("is-left");
        leftButtonContainer.appendChild(leftButton)
    }
    console.log("page"+page);
}
afficherUser(pageActuel);

</script>

<style>
    button {
        padding: 8px 16px;
        background: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
</style>