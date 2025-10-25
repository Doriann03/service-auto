<?php
require_once '../../includes/auth.php';
require_once '../../includes/log_utils.php';
require_once '../../includes/libraries/dompdf/autoload.inc.php';
requireLogin();
if (!isAdmin()) exit;

use Dompdf\Dompdf;

$data = json_decode($_POST['charts'] ?? '', true);
if (!$data) {
    echo "Eroare: nu s-au transmis graficele.";
    exit;
}

$html = '<h2 style="text-align:center;">Grafice Activitate Service Auto</h2>';

foreach ($data as $title => $imgBase64) {
    $html .= "<div style='margin:20px auto; text-align:center;'>
                <img src='$imgBase64' style='max-width:100%; height:auto; border:1px solid #ccc; padding:8px;'>
              </div>";
}

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$ida = $_SESSION['user']['id'] ?? null;
$nume = $_SESSION['user']['nume'] ?? '';
logAdminAction($ida, $nume, "Export grafice activitate PDF");

$dompdf->stream("grafice_activitate.pdf", ["Attachment" => true]);
exit;
