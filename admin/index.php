<?php

declare(strict_types=1);

if (!defined('APP_BOOTSTRAPPED')) {
    require dirname(__DIR__) . '/app/bootstrap.php';
}

$allowedTables = [
    'projects' => 'portfolio_project',
    'skills' => 'portfolio_skill',
    'education' => 'portfolio_education',
    'experience' => 'portfolio_experience',
    'research' => 'portfolio_research',
    'certificates' => 'portfolio_certificate',
    'messages' => 'portfolio_contactmessage',
    'resume_access' => 'portfolio_resumeaccess',
];

$adminPassword = (string) getenv('PHP_ADMIN_PASSWORD');
if ($adminPassword === '' && (getenv('APP_ENV') ?: 'local') === 'production') {
    http_response_code(503);
    exit('Admin credentials are not configured.');
}
$adminPassword = $adminPassword !== '' ? $adminPassword : 'change-me';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (($method === 'POST') && ($_POST['action'] ?? '') === 'login') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $loginError = 'Your session expired. Please reload the page and try again.';
    } elseif (hash_equals($adminPassword, (string) ($_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['php_admin'] = true;
    } else {
        $loginError = 'Invalid password.';
    }
}
if (($method === 'POST') && ($_POST['action'] ?? '') === 'logout' && verify_csrf($_POST['csrf_token'] ?? null)) {
    unset($_SESSION['php_admin']);
    redirect('/admin/');
}

if (empty($_SESSION['php_admin'])):
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portfolio Admin</title><link rel="stylesheet" href="/assets/css/admin-dashboard.css"></head><body><main class="admin-login"><form method="post"><h1>Portfolio Admin</h1><?php if (!empty($loginError)): ?><p role="alert"><?= e($loginError) ?></p><?php endif ?><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="login"><label>Password</label><input type="password" name="password" autofocus required><button type="submit">Sign in</button></form></main></body></html>
<?php
exit;
endif;

$parts = explode('/', trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));
$section = $parts[1] ?? 'dashboard';
$table = $allowedTables[$section] ?? null;

if ($method === 'POST' && $table) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        exit('Invalid form token. Please reload the page and try again.');
    }
    $action = $_POST['action'] ?? '';
    $columns = [];
    foreach (table_columns($pdo, $table) as $name) {
        if (!in_array($name, ['id', 'created_at', 'updated_at'], true)) {
            $columns[] = $name;
        }
    }
    if ($action === 'delete' && !empty($_POST['id'])) {
        $pdo->prepare('DELETE FROM ' . $table . ' WHERE id = ?')->execute([(int) $_POST['id']]);
    } elseif ($action === 'update' && !empty($_POST['id'])) {
        $values = [];
        $assignments = [];
        foreach ($columns as $column) {
            $assignments[] = $column . ' = ?';
            $values[] = $column === 'is_read' || $column === 'revoked' || $column === 'featured' || $column === 'is_active'
                ? (isset($_POST[$column]) ? 1 : 0)
                : ($_POST[$column] ?? '');
        }
        $values[] = (int) $_POST['id'];
        $pdo->prepare('UPDATE ' . $table . ' SET ' . implode(', ', $assignments) . ' WHERE id = ?')->execute($values);
    } elseif ($action === 'create') {
        $values = [];
        $placeholders = [];
        foreach ($columns as $column) {
            $placeholders[] = '?';
            $values[] = $column === 'is_read' || $column === 'revoked' || $column === 'featured' || $column === 'is_active'
                ? (isset($_POST[$column]) ? 1 : 0)
                : ($_POST[$column] ?? '');
        }
        $pdo->prepare('INSERT INTO ' . $table . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')')->execute($values);
    }
    redirect('/admin/' . $section . '/');
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portfolio Admin</title><link rel="stylesheet" href="/assets/css/admin-dashboard.css"></head><body>
<div class="admin-shell">
  <aside><h2>Portfolio Admin</h2><nav>
    <a href="/admin/">Dashboard</a>
    <?php foreach ($allowedTables as $label => $tableName): ?><a href="/admin/<?= e($label) ?>/"><?= e(str_replace('_', ' ', ucfirst($label))) ?></a><?php endforeach ?>
  </nav><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="logout"><button type="submit">Sign out</button></form></aside>
  <main>
    <?php if ($section === 'dashboard'): ?>
      <h1>Dashboard</h1>
      <div class="admin-stats"><?php foreach ($allowedTables as $label => $tableName): ?><a href="/admin/<?= e($label) ?>/"><strong><?= (int) $pdo->query('SELECT COUNT(*) FROM ' . $tableName)->fetchColumn() ?></strong><span><?= e(str_replace('_', ' ', ucfirst($label))) ?></span></a><?php endforeach ?></div>
    <?php elseif ($table): ?>
      <h1><?= e(str_replace('_', ' ', ucfirst($section))) ?></h1>
      <?php
      $rows = all_rows($pdo, 'SELECT * FROM ' . $table . ' ORDER BY id DESC');
      $columns = [];
      foreach (table_columns($pdo, $table) as $column) {
          if (!in_array($column, ['id', 'created_at', 'updated_at'], true)) $columns[] = $column;
      }
      ?>
      <details open><summary>Add new record</summary><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create"><?php foreach ($columns as $column): ?><label><?= e(str_replace('_', ' ', ucfirst($column))) ?><input name="<?= e($column) ?>" value=""></label><?php endforeach ?><button type="submit">Create</button></form></details>
      <?php foreach ($rows as $row): ?><details><summary><?= e((string) ($row['title'] ?? $row['name'] ?? $row['full_name'] ?? $row['subject'] ?? 'Record #' . $row['id'])) ?></summary><form method="post" class="admin-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><?php foreach ($columns as $column): ?><label><?= e(str_replace('_', ' ', ucfirst($column))) ?><?php if (strlen((string) $row[$column]) > 120): ?><textarea name="<?= e($column) ?>" rows="5"><?= e($row[$column]) ?></textarea><?php else: ?><input name="<?= e($column) ?>" value="<?= e($row[$column]) ?>"><?php endif ?></label><?php endforeach ?><button type="submit">Update</button></form><form method="post" onsubmit="return confirm('Delete this record?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="danger" type="submit">Delete</button></form></details><?php endforeach ?>
    <?php endif ?>
  </main>
</div>
</body></html>
