<?php

$to = getenv('PORTFOLIO_CONTACT_TO') ?: null; 
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
  header('Location: index.php?err=1');
  exit;
}

$subject = "Portfolio message from {$name}";
$body = "Name: {$name}\nEmail: {$email}\n\n{$message}";

$sent = false;
if ($to) {

  $sent = @mail($to, $subject, $body, "From: {$email}");
}


$logLine = json_encode(['ts' => date('c'), 'name' => $name, 'email' => $email, 'message' => $message]) . PHP_EOL;
file_put_contents(__DIR__ . '/messages.log', $logLine, FILE_APPEND);

header('Location: index.php?ok=1');
exit;
