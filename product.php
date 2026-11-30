<?php
$id = (int) ($_GET['id'] ?? 0);
header('Location: produkorang.html' . ($id ? '?id=' . $id : ''), true, 302);
exit;