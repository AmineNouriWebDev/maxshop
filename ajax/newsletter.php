<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
include("../include.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

$email = trim((string) ($_POST['email'] ?? $_POST['abonner'] ?? ''));
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Veuillez saisir une adresse e-mail valide.']);
    exit;
}

global $connexion;
@mysqli_query($connexion, "CREATE TABLE IF NOT EXISTS `newsletter` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$email_safe = mysqli_real_escape_string($connexion, $email);
$check = executeRequete("SELECT id FROM `newsletter` WHERE `email` = '" . $email_safe . "' LIMIT 1");
if ($check && mysqli_num_rows($check) > 0) {
    echo json_encode(['ok' => true, 'already' => true, 'message' => 'Vous êtes déjà inscrit(e) à notre newsletter !']);
    exit;
}

$ins = executeRequete("INSERT INTO `newsletter` (`email`) VALUES ('" . $email_safe . "')");
if ($ins) {
    echo json_encode(['ok' => true, 'already' => false, 'message' => 'Merci ! Votre inscription aux offres exclusives est confirmée.']);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Impossible d\'enregistrer votre inscription pour le moment.']);
}
