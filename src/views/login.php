<?php $title = 'Connexion'; ?>
<div class="login-box">
  <img src="assets/logo.svg" alt="Legrand GRC" class="login-logo">
  <p class="muted">Pilotage de la sécurité de l'information — risques, conformité ISO 27001 / RGSSI, audits.</p>
  <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('login')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <label>E-mail<input type="email" name="email" value="<?= e($email) ?>" required autofocus></label>
    <label>Mot de passe<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn primary block" type="submit">Se connecter</button>
  </form>
  <?php if (getenv('DEMO_PASSWORD')): ?>
  <div class="flash ok">
    <strong>Démonstration en lecture seule</strong><br>
    E-mail : <code>demo@legrand-grc.local</code><br>
    Mot de passe : <code><?= e((string) getenv('DEMO_PASSWORD')) ?></code><br>
    <small>Données fictives (banque de démonstration). Le code source est sur
    <a href="https://github.com/Flav-legrand/legrand-grc" rel="noopener">GitHub</a>.</small>
  </div>
  <?php endif; ?>
  <p class="tiny muted">Accès réservé. Toutes les actions sont journalisées.</p>
</div>
