<?php
declare(strict_types=1);

require("../app/helpers.php");

function render_plant(array $p): void
{
    require("../templates/plant.php");
}

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT p.*,u.name farmer_name,u.email farmer_email,u.phone farmer_phone FROM plants p JOIN users u ON u.id=p.farmer_id WHERE p.id=? AND p.status='approved'");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) {
    http_response_code(404);
    exit('المنتج غير موجود');
}

$pageTitle = $p['name'];

template_render_header();
render_plant($p);
template_render_footer();
