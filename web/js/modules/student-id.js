export function studentIdReplace(){
    const champNumEtudiant = document.getElementById('numEtudiant');
    if (champNumEtudiant) {
        champNumEtudiant.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
}