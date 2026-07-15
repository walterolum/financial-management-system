<?php
/**
 * Login View - LOMAM-MOT AIFMS
 * Rendered inside layouts/auth.php
 *
 * Variables available:
 *   $_POST data for old input repopulation
 */

$_oldEmail = $_POST['email'] ?? old('email');
$_oldRemember = isset($_POST['remember']) || old('remember') === '1';
$_formErrors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_errors']);
?>

<div class="auth-form-wrapper">

    <div class="auth-form-header">
        <h2 class="auth-form-title">Welcome Back</h2>
        <p class="auth-form-subtitle">Sign in to access your LOMAM-MOT AIFMS account</p>
    </div>

    <form method="POST" action="<?= url('login') ?>" class="auth-form" id="loginForm" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="email" class="form-label">Username or Email</label>
            <div class="input-icon-wrapper">
                <i class="fas fa-user input-icon"></i>
                <input
                    type="text"
                    id="email"
                    name="email"
                    class="form-control<?= isset($_formErrors['email']) ? ' is-invalid' : '' ?>"
                    placeholder="Enter your username or email"
                    value="<?= htmlspecialchars($_oldEmail, ENT_QUOTES, 'UTF-8') ?>"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>
            <?php if (isset($_formErrors['email'])): ?>
                <div class="form-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($_formErrors['email'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon-wrapper">
                <i class="fas fa-lock input-icon"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control<?= isset($_formErrors['password']) ? ' is-invalid' : '' ?>"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                >
                <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password" tabindex="-1">
                    <i class="fas fa-eye" id="passwordToggleIcon"></i>
                </button>
            </div>
            <?php if (isset($_formErrors['password'])): ?>
                <div class="form-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($_formErrors['password'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group form-row">
            <label class="checkbox-wrapper">
                <input type="checkbox" name="remember" value="1" class="form-checkbox"<?= $_oldRemember ? ' checked' : '' ?>>
                <span class="checkbox-label">Remember me</span>
            </label>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block btn-login" id="loginBtn">
                <span class="btn-text" id="loginBtnText">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </span>
                <span class="btn-loading" id="loginBtnLoading" style="display:none;">
                    <i class="fas fa-spinner fa-spin"></i> Signing in...
                </span>
            </button>
        </div>
    </form>

    <div class="auth-form-footer">
        <p class="auth-business-name">
            <i class="fas fa-leaf"></i>
            <?= htmlspecialchars(Helper::getSetting('business_name', 'LOMAM-MOT'), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <p class="auth-version">v<?= htmlspecialchars(APP_VERSION, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.getElementById('passwordToggle');
    var passwordInput = document.getElementById('password');
    var toggleIcon = document.getElementById('passwordToggleIcon');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
                toggleBtn.setAttribute('aria-label', 'Hide password');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
                toggleBtn.setAttribute('aria-label', 'Show password');
            }
        });
    }

    var form = document.getElementById('loginForm');
    var loginBtn = document.getElementById('loginBtn');
    var btnText = document.getElementById('loginBtnText');
    var btnLoading = document.getElementById('loginBtnLoading');

    if (form) {
        form.addEventListener('submit', function() {
            if (form.checkValidity()) {
                loginBtn.disabled = true;
                btnText.style.display = 'none';
                btnLoading.style.display = 'inline-flex';
            }
        });
    }
});
</script>
