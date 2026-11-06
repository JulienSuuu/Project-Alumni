<?php
use WebApp\Lib\Session;
?>

<?php if (Session::getInstance()->exists("flash_success")): ?>
    <div class="notification is-success is-light mb-4">
        <button class="delete" onclick="this.parentElement.style.display='none';"></button>
        <?= htmlspecialchars(Session::getInstance()->get("flash_success")); ?>
    </div>
    <?php Session::getInstance()->unset("flash_success"); ?>
<?php endif; ?>


<?php if (Session::getInstance()->exists("flash_erreur")): ?>
    <div class="notification is-danger is-light mb-4">
        <button class="delete" onclick="this.parentElement.style.display='none';"></button>
        <?= htmlspecialchars(Session::getInstance()->get("flash_erreur")); ?>
    </div>
    <?php Session::getInstance()->unset("flash_erreur"); ?>
<?php endif; ?>


<?php if (Session::getInstance()->exists("flash_warning")): ?>
    <div class="notification is-warning is-light mb-4">
        <button class="delete" onclick="this.parentElement.style.display='none';"></button>
        <?= htmlspecialchars(Session::getInstance()->get("flash_warning")); ?>
    </div>
    <?php Session::getInstance()->unset("flash_warning"); ?>
<?php endif; ?>


<?php if (Session::getInstance()->exists("flash_info")): ?>
    <div class="notification is-info is-light mb-4">
        <button class="delete" onclick="this.parentElement.style.display='none';"></button>
        <?= htmlspecialchars(Session::getInstance()->get("flash_info")); ?>
    </div>
    <?php Session::getInstance()->unset("flash_info"); ?>
<?php endif; ?>
