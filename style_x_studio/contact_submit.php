<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: contact.php'); exit; }
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    exit('Please enter a valid name, email, subject and message. <a href="contact.php">Go back</a>');
}
if (mb_strlen($name) > 100 || mb_strlen($email) > 190 || mb_strlen($subject) > 200 || mb_strlen($message) > 5000) {
    exit('Your message is too long. <a href="contact.php">Go back</a>');
}
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$stmt = $pdo->prepare('INSERT INTO contact_messages (user_id,name,email,subject,message) VALUES (?,?,?,?,?)');
$stmt->execute([$userId, $name, $email, $subject, $message]);
$id = (int)$pdo->lastInsertId();
$_SESSION['last_contact_message_id'] = $id;
header('Location: contact_sent.php?id=' . $id); exit;
?>