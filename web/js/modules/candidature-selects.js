export function initCandidatureSelect() {
    const form = document.getElementById('formCandidature');
    if (!form) return;

    const departementSelect = document.getElementById('departement');
    const diplomeSelect = document.getElementById('diplome');
    const parcoursSelect = document.getElementById('parcours');
    const conteneurParcours = document.getElementById('conteneurParcours');

    const diplomesData = JSON.parse(form.dataset.diplomes || '{}');
    const parcoursData = JSON.parse(form.dataset.parcours || '{}');
    const ancienDiplome = form.dataset.ancienDiplome || '';
    const ancienParcours = form.dataset.ancienParcours || '';

    if (departementSelect && diplomeSelect && parcoursSelect && conteneurParcours) {
        departementSelect.addEventListener('change', function () {
            chargerDiplomes(diplomesData, diplomeSelect, parcoursSelect, conteneurParcours, this.value);
        });

        diplomeSelect.addEventListener('change', function () {
            chargerParcours(parcoursData, parcoursSelect, conteneurParcours, this.value);
        });

        if (departementSelect.value) {
            chargerDiplomes(diplomesData, diplomeSelect, parcoursSelect, conteneurParcours, departementSelect.value, ancienDiplome);
            if (ancienDiplome) {
                chargerParcours(parcoursData, parcoursSelect, conteneurParcours, ancienDiplome, ancienParcours);
            }
        }
    }
}

function chargerDiplomes(diplomesData, diplomeSelect, parcoursSelect, conteneurParcours, depChoisi, diplomeASelectionner = '') {
    diplomeSelect.innerHTML = '<option value="">Sélectionnez le diplôme</option>';
    parcoursSelect.innerHTML = '<option value="">Sélectionnez d\'abord un diplôme</option>';
    conteneurParcours.style.display = 'none';
    parcoursSelect.removeAttribute('required');

    if (diplomesData[depChoisi]) {
        for (const [valeur,libelle] of Object.entries(diplomesData[depChoisi])) {
            const option = document.createElement('option');
            option.value = valeur;
            option.textContent = libelle;
            if (valeur === diplomeASelectionner) {
                option.selected = true;
            }
            diplomeSelect.appendChild(option);
        }
    } else {
        diplomeSelect.innerHTML = '<option value="">Sélectionnez d\'abord un département</option>';
    }
}

function chargerParcours(parcoursData, parcoursSelect, conteneurParcours, diplomeChoisi, parcoursASelectionner = '') {
    parcoursSelect.innerHTML = '<option value="">Sélectionnez le parcours</option>';
    if (parcoursData[diplomeChoisi]) {
        conteneurParcours.style.display = 'block';
        parcoursSelect.setAttribute('required', 'required');
        for (const [valeur, libelle] of Object.entries(parcoursData[diplomeChoisi])) {
            const option = document.createElement('option');
            option.value = valeur;
            option.textContent = libelle;
            if (valeur === parcoursASelectionner) {
                option.selected = true;
            }
            parcoursSelect.appendChild(option);
        }
    } else {
        conteneurParcours.style.display = 'none';
        parcoursSelect.removeAttribute('required');
    }
}