<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

function h($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function flash_set($message, $type = 'info') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function flash_get() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    // Login is no longer required for the system.
    return true;
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }

    $conn = db_connect();
    $stmt = $conn->prepare('SELECT id, username, name, role FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}


function render_header($title = '') {
    $user = current_user();
    $pageTitle = trim($title) ? $title . ' | ' . APP_NAME : APP_NAME;
    $flash = flash_get();
    $isLoginPage = basename($_SERVER['PHP_SELF']) === 'login.php';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php if (!$isLoginPage): ?>
<header>
    <div class="brand"><a href="dashboard.php"><?php echo h(APP_NAME); ?></a></div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="items.php">Items</a>
        <a href="borrowers.php">Borrowers</a>
        <a href="borrow.php">Borrow</a>
        <a href="return.php">Return</a>
        <a href="history.php">History</a>
        <?php if ($user): ?>
            <a href="logout.php" class="logout">Logout</a>
        <?php endif; ?>
    </nav>
</header>
<?php endif; ?>
<main>
    <?php if ($flash): ?>
        <div class="flash <?php echo h($flash['type']); ?>"><?php echo h($flash['message']); ?></div>
    <?php endif; ?>
    <?php if (!$isLoginPage): ?><h1><?php echo h($title); ?></h1><?php endif; ?>
<?php
}

function render_footer() {
    ?>
</main>
<footer>
    <p>Powered by Barangay Borrow Checker Management System</p>
</footer>
</body>
</html>
<?php
}
