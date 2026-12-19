<?php
/**
 * @var ?string $error
 * @var View $view
 */

use WebApp\HTML\View;

$errors ??= null;
$view->addStyle("password.css");
?>

<div class="field mb-4">
    <label class="label" for="password">Mot de passe</label>
    <div class="control has-icons-left has-icons-right password-field-control">
        <input class="input <?= isset($error) ? 'is-danger' : '' ?>"
               type="password" id="password" name="password"
               placeholder="********" minlength="12" required>
        <span class="icon is-small is-left">
                                <i class="fas fa-lock"></i>
                                </span>
        <button type="button"
                class="password-toggle-btn"
                id="togglePassword"
                aria-label="Afficher le mot de passe"
                aria-pressed="false">
            <i class="fas fa-eye" id="togglePasswordIcon"></i>
        </button>
    </div>
    <?php if (!is_null($error)): ?>
        <p class="help is-danger mt-1"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</div>

<script type="module" src="/js/modules/togglePasswordView.js"></script>


