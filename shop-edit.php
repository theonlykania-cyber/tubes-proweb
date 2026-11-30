<?php
require 'config/bootstrap.php';
auth();
header('Location: edit.html', true, 302);
exit;