<?php
// inc/functions.php
$sections = [];

function startSection($name) {
    ob_start();
}

function endSection($name) {
    global $sections;
    $sections[$name] = ob_get_clean();
}

// تغيير اسم الدالة من yield إلى yieldSection
function yieldSection($name) {
    global $sections;
    echo $sections[$name] ?? '';
}

function extend($template) {
    include $template;
}
?>