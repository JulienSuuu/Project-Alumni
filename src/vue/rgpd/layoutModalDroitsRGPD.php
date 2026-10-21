<div id="affichageDroitsRGPD" class="modal">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">Consentments RGPD et préférences</p>
        <?php
        /**
         * @var string $chemin
         */
        require __DIR__ . "/{$chemin}";
        ?>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Functions to open and close a modal
        function openModal($el) {
            $el.classList.add('is-active');
        }

        function closeModal($el) {
            $el.classList.remove('is-active');
        }

        window.onload = function() {
            openModal(affichageDroitsRGPD);
        };

        // Add a click event on various child elements to close the parent modal
        (document.querySelectorAll('.modal-card-head .delete') || []).forEach(($close) => {
            const $target = $close.closest('.modal');

            $close.addEventListener('click', () => {
                closeModal($target);
            });
        });
    });
</script>