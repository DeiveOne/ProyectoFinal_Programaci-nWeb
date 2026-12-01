<?php
$token = rawurlencode((string)($_GET['token'] ?? ''));
header('Location: ../public/index.php?route=reset&token=' . $token);
exit;