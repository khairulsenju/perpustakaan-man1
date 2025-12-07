<?php
$pageTitle = "Login";
require 'header.php';

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<section class="section">
    <div class="card-login">
        <h3 class="center">Login Sistem</h3>
        <form action="login_process.php" method="post">
            <label>Login sebagai</label>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="member">Member</option>
                <option value="kepsek">Kepala Sekolah</option>
            </select>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <div class="input-password-wrapper">
                <input type="password" name="password" id="password" required>
                <span class="toggle-password" id="togglePassword">👁</span>
            </div>

            <button type="submit" class="btn primary" style="width:100%;margin-top:.4rem;">Login</button>
        </form>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pw = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    if (pw && toggle) {
        toggle.addEventListener('click', function () {
            const type = pw.getAttribute('type') === 'password' ? 'text' : 'password';
            pw.setAttribute('type', type);
            toggle.textContent = type === 'password' ? '👁' : '🙈';
        });
    }
});
</script>

<?php require 'footer.php'; ?>
