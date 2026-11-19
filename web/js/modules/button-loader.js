export function initBtnLoader(idTarget){
    const target = document.getElementById(idTarget)
    const btnSubmit = document.getElementById('btnSubmit')

    if(target && btnSubmit){
        target.addEventListener('submit', function () {
            btnSubmit.classList.add('is-loading')
            btnSubmit.disabled = true
        })
    }
}