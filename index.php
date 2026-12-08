<?php

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = '/' . trim((string) $uri, '/');
if ($uri === '/') {
    $uri = '';
}

$requestedFile = realpath(__DIR__ . $uri);
$documentRoot = realpath(__DIR__);
if ($uri !== '' && $requestedFile !== false && $documentRoot !== false && str_starts_with($requestedFile, $documentRoot . DIRECTORY_SEPARATOR) && is_file($requestedFile)) {
    $extension = strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION));
    $types = ['css' => 'text/css', 'js' => 'application/javascript', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'pdf' => 'application/pdf', 'woff2' => 'font/woff2'];
    if (isset($types[$extension])) {
        header('Content-Type: ' . $types[$extension]);
        header('Cache-Control: public, max-age=604800, immutable');
        readfile($requestedFile);
        exit;
    }
    if ($uri !== '/index.php') {
        http_response_code(404);
        exit;
    }
    $uri = '';
}

if (str_starts_with($uri, '/media/')) {
    $path = realpath(__DIR__ . '/media' . substr($uri, 6));
    $mediaRoot = realpath(__DIR__ . '/media');
    if ($path !== false && $mediaRoot !== false && str_starts_with($path, $mediaRoot . DIRECTORY_SEPARATOR) && is_file($path)) {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $types = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'doc' => 'application/msword', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        header('Content-Type: ' . ($types[$extension] ?? 'application/octet-stream'));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
    http_response_code(404);
    exit;
}

$route = rtrim($uri, '/');

if ($route === '/admin' || str_starts_with($route, '/admin/')) {
    require __DIR__ . '/admin/index.php';
    exit;
} elseif ($route === '' || $route === '/index.php') {
    $activePage = 'home';
    $pageTitle = 'Bhupendra Neupane — Health Informatics & Digital Health';
    $featuredProjects = all_rows($pdo, 'SELECT * FROM portfolio_project WHERE featured = 1 ORDER BY sort_order ASC, created_at DESC LIMIT 4');
    $projectCount = (int) $pdo->query('SELECT COUNT(*) FROM portfolio_project')->fetchColumn();
    $skillAreaCount = (int) $pdo->query('SELECT COUNT(DISTINCT category) FROM portfolio_skill')->fetchColumn();
    $educationEntries = all_rows($pdo, 'SELECT * FROM portfolio_education ORDER BY sort_order ASC');
    $contentTemplate = __DIR__ . '/templates/home.php';
} elseif ($route === '/about') {
    redirect('/');
} elseif ($route === '/skills') {
    $activePage = 'skills';
    $pageTitle = 'Skills | Bhupendra Neupane';
    $skillGroups = [
        'programming' => ['Programming', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'programming' ORDER BY sort_order ASC, name ASC")],
        'frameworks' => ['Frameworks & Web Development', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'frameworks' ORDER BY sort_order ASC, name ASC")],
        'data' => ['Data & Databases', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'data' ORDER BY sort_order ASC, name ASC")],
        'health' => ['Health Informatics & Digital Health', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'health' ORDER BY sort_order ASC, name ASC")],
        'tools' => ['Tools & Technologies', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'tools' ORDER BY sort_order ASC, name ASC")],
    ];
    $contentTemplate = __DIR__ . '/templates/skills.php';
} elseif ($route === '/projects') {
    $activePage = 'projects';
    $pageTitle = 'Projects | Bhupendra Neupane';
    $projects = all_rows($pdo, 'SELECT * FROM portfolio_project ORDER BY featured DESC, sort_order ASC, created_at DESC');
    $contentTemplate = __DIR__ . '/templates/projects.php';
} elseif (str_starts_with($route, '/projects/') && $route !== '/projects/') {
    $activePage = 'project';
    $slug = rawurldecode(substr($route, strlen('/projects/')));
    $project = one_row($pdo, 'SELECT * FROM portfolio_project WHERE slug = ? LIMIT 1', [$slug]);
    if (!$project) {
        http_response_code(404);
        $contentTemplate = __DIR__ . '/templates/404.php';
    } else {
        $pageTitle = $project['title'] . ' | Bhupendra Neupane';
        $pageDescription = text_excerpt((string) $project['description'], 155);
        $contentTemplate = __DIR__ . '/templates/project_detail.php';
    }
} elseif ($route === '/education') {
    $activePage = 'education';
    $pageTitle = 'Education | Bhupendra Neupane';
    $educationEntries = all_rows($pdo, 'SELECT * FROM portfolio_education ORDER BY sort_order ASC');
    $contentTemplate = __DIR__ . '/templates/education.php';
} elseif (str_starts_with($route, '/experience/detail/')) {
    $activePage = 'experience';
    $detailKey = rawurldecode(substr($route, strlen('/experience/detail/')));
    if (str_starts_with($detailKey, 'certificate-')) {
        $experienceDetail = one_row($pdo, 'SELECT * FROM portfolio_certificate WHERE id = ? LIMIT 1', [(int) substr($detailKey, strlen('certificate-'))]);
        $experienceDetailType = 'certificate';
    } else {
        $experienceDetail = one_row($pdo, 'SELECT * FROM portfolio_experience WHERE id = ? LIMIT 1', [(int) $detailKey]);
        $experienceDetailType = 'experience';
    }
    if (!$experienceDetail) {
        http_response_code(404);
        $pageTitle = 'Experience not found';
        $contentTemplate = __DIR__ . '/templates/404.php';
    } else {
        $pageTitle = ($experienceDetailType === 'certificate' ? $experienceDetail['title'] : $experienceDetail['position']) . ' | Bhupendra Neupane';
        $contentTemplate = __DIR__ . '/templates/experience_detail.php';
    }
} elseif ($route === '/experience') {
    $activePage = 'experience';
    $pageTitle = 'Experience | Bhupendra Neupane';
    $experienceEntries = all_rows($pdo, 'SELECT * FROM portfolio_experience ORDER BY sort_order ASC');
    $certificateItems = all_rows($pdo, 'SELECT * FROM portfolio_certificate ORDER BY sort_order ASC');
    $projectExperienceEntries = all_rows($pdo, 'SELECT * FROM portfolio_project ORDER BY featured DESC, sort_order ASC, created_at DESC');
    $contentTemplate = __DIR__ . '/templates/experience.php';
} elseif (str_starts_with($route, '/research/detail/')) {
    $activePage = 'research';
    $researchDetail = one_row($pdo, 'SELECT * FROM portfolio_research WHERE id = ? LIMIT 1', [(int) rawurldecode(substr($route, strlen('/research/detail/')))]);
    if (!$researchDetail) {
        http_response_code(404);
        $pageTitle = 'Research not found';
        $contentTemplate = __DIR__ . '/templates/404.php';
    } else {
        $pageTitle = $researchDetail['title'] . ' | Bhupendra Neupane';
        $contentTemplate = __DIR__ . '/templates/research_detail.php';
    }
} elseif ($route === '/research') {
    $activePage = 'research';
    $pageTitle = 'Research | Bhupendra Neupane';
    $researchItems = all_rows($pdo, 'SELECT * FROM portfolio_research ORDER BY sort_order ASC');
    $contentTemplate = __DIR__ . '/templates/research.php';
} elseif ($route === '/certificates') {
    redirect('/experience/');
} elseif ($route === '/resume/download') {
    $path = resume_pdf_path($pdo);
    if ($path === null) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="Bhupendra-Neupane-Resume.pdf"');
    header('Cache-Control: no-store, no-cache, must-revalidate, private');
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
} elseif ($route === '/resume/preview') {
    $path = resume_pdf_path($pdo);
    if ($path === null) {
        http_response_code(404);
        exit;
    }
    header('Content-Type: application/pdf');
    header('Cache-Control: no-store, no-cache, must-revalidate, private');
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
} elseif ($route === '/resume') {
    $activePage = 'resume';
    $pageTitle = 'Resume | Bhupendra Neupane';
    $downloadForm = ($_GET['action'] ?? '') === 'download' || ($_POST['action'] ?? '') === 'download';
    $resumeSuccess = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $downloadForm) {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $organization = trim((string) ($_POST['organization'] ?? ''));
        $role = trim((string) ($_POST['role'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $authorization = isset($_POST['authorization']);
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $resumeErrors = 'Your session expired. Please reload the form and try again.';
        } elseif (text_length($fullName) > 120 || text_length($organization) > 160 || text_length($role) > 160 || $fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $authorization === false) {
            $resumeErrors = 'Please complete the required fields with valid information.';
        } else {
            $statement = $pdo->prepare('INSERT INTO portfolio_resumeaccess (full_name, organization, role, reason, contact_number, email, organization_website, accessed_at, revoked) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)');
            $statement->execute([
                $fullName,
                $organization,
                $role,
                trim((string) ($_POST['reason'] ?? '')),
                trim((string) ($_POST['contact_number'] ?? '')),
                $email,
                trim((string) ($_POST['organization_website'] ?? '')),
                gmdate('Y-m-d H:i:s'),
            ]);
            $path = resume_pdf_path($pdo);
            if ($path !== null) {
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . basename($path) . '"');
                header('Cache-Control: no-store, no-cache, must-revalidate, private');
                readfile($path);
                exit;
            }
        }
    }
    $educationEntries = all_rows($pdo, 'SELECT * FROM portfolio_education ORDER BY sort_order ASC');
    $skillGroups = [
        'programming' => ['Programming', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'programming' ORDER BY sort_order ASC, name ASC")],
        'frameworks' => ['Frameworks & Web Development', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'frameworks' ORDER BY sort_order ASC, name ASC")],
        'data' => ['Data & Databases', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'data' ORDER BY sort_order ASC, name ASC")],
        'health' => ['Health Informatics & Digital Health', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'health' ORDER BY sort_order ASC, name ASC")],
        'tools' => ['Tools & Technologies', all_rows($pdo, "SELECT * FROM portfolio_skill WHERE category = 'tools' ORDER BY sort_order ASC, name ASC")],
    ];
    $resumeExperienceEntries = all_rows($pdo, 'SELECT * FROM portfolio_experience ORDER BY sort_order ASC');
    $resumeResearchItems = all_rows($pdo, 'SELECT * FROM portfolio_research ORDER BY sort_order ASC');
    $resumeCertificateItems = all_rows($pdo, 'SELECT * FROM portfolio_certificate ORDER BY sort_order ASC');
    $resumeProjectEntries = all_rows($pdo, 'SELECT * FROM portfolio_project ORDER BY featured DESC, sort_order ASC, created_at DESC');
    $contentTemplate = __DIR__ . '/templates/resume.php';
} elseif ($route === '/contact') {
    $activePage = 'contact';
    $pageTitle = 'Contact | Bhupendra Neupane';
    $contactSuccess = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        $honeypot = trim((string) ($_POST['website'] ?? ''));
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            $contactError = 'Your session expired. Please reload the form and try again.';
        } elseif ($honeypot === '' && $name !== '' && text_length($name) <= 120 && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject !== '' && text_length($subject) <= 200 && $message !== '' && text_length($message) <= 5000) {
            $statement = $pdo->prepare('INSERT INTO portfolio_contactmessage (name, email, subject, message, created_at, is_read) VALUES (?, ?, ?, ?, ?, 0)');
            $statement->execute([$name, $email, $subject, $message, gmdate('Y-m-d H:i:s')]);
            $contactSuccess = true;
        } else {
            $contactError = 'Please complete all fields with valid information.';
        }
    }
    $contentTemplate = __DIR__ . '/templates/contact.php';
} elseif ($route === '/robots.txt') {
    header('Content-Type: text/plain');
    echo "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: " . absolute_url('/sitemap.xml') . "\n";
    exit;
} elseif ($route === '/sitemap.xml') {
    header('Content-Type: application/xml');
    $projects = all_rows($pdo, 'SELECT slug FROM portfolio_project ORDER BY sort_order ASC');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (['', '/about/', '/skills/', '/projects/', '/education/', '/experience/', '/research/', '/contact/'] as $path) {
        echo '<url><loc>' . e(absolute_url($path)) . '</loc></url>';
    }
    foreach ($projects as $project) {
        echo '<url><loc>' . e(absolute_url('/projects/' . rawurlencode($project['slug']) . '/')) . '</loc></url>';
    }
    echo '</urlset>';
    exit;
} else {
    http_response_code(404);
    $activePage = '';
    $pageTitle = 'Page not found';
    $contentTemplate = __DIR__ . '/templates/404.php';
}

require __DIR__ . '/templates/base.php';
