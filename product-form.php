<?php
require 'config/bootstrap.php';
auth();
$id=(int)($_GET['id']??0);
header('Location: '.($id?'edit.html?id='.$id:'tambahkan.html'), true, 302);
exit;