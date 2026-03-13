<?php
declare(strict_types=1);

require("../app/helpers.php");

function render_plants(array $categories, string $category, string $q, array $plants): void
{
    require("../templates/plants.php");
}

$pageTitle = 'سوق النباتات الطبية';
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = "SELECT p.*,u.name farmer_name FROM plants p JOIN users u ON u.id=p.farmer_id WHERE p.status='approved'";
$params = [];

if ($q !== '') {
    $sql .= ' AND (p.name LIKE ? OR p.botanical_name LIKE ? OR p.description LIKE ?)';
    $params = ["%$q%", "%$q%", "%$q%"];
}
if ($category !== '') {
    $sql .= ' AND p.category=?';
    $params[] = $category;
}

$sql .= ' ORDER BY p.created_at DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$plants = $stmt->fetchAll();
$categories = db()->query("SELECT DISTINCT category FROM plants WHERE status='approved' ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

template_render_header();
render_plants($categories, $category, $q, $plants);
template_render_footer();
