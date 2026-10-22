<?php
use WebApp\Services\UrlService;
?>
<h1 class="title has-text-centered mb-5">Gestion des comptes</h1>
<body class="is-flex">
    <ul id="listeUtilisateur" class="column is-fullheight">

    </ul>
    <div id="buttonContainer" class="columns is-fixed-bottom">
        <div id="leftButton" class="column is-left">
        </div>
        <div id="rightButton" class="column is-right">
        </div>
    </div>
</body>

<script>
let listeUtilisateur = ['mec1','mec2','moi','ta famille','Petru','Mathis','Matys','rdm','kdkdk','legars','ish','autre','mec12','mec22','moi2','ta famille2','Petru2','Mathis2','Matys2','rdm2','kdkdk2','legars2','ish2','autre2'];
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
    for(let i = page*10;i<page*10+10 && i<tailleListeUtilisateur;i++){
        let user = listeUtilisateur[i];
        let nouvelUtilisateur = document.createElement("li");
        let button = document.createElement("button");
        nouvelUtilisateur.textContent = i+1;
        nouvelUtilisateur.classList.add("columns","has-text-weight-bold","is-align-items-center","is-vcentered","is-size-5","mt-3");
        button.classList.add("button","is-size-4","ml-3");
        button.textContent=user;
        button.onclick = function() {
            window.location.href = `<?=UrlService::generateUrl("administrateur", "afficherCompteUtilisateur",["__USER__"])?>`.replace("__USER__", encodeURIComponent(user));
        };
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
