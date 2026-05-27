<?php
include("connessione.php");
$ri="";
if (isset($_POST['nome']) && isset($_POST['rec'])) {
    $nome = htmlspecialchars($_POST['nome']);
    $recensione = htmlspecialchars($_POST['rec']);

    $sql = "INSERT INTO recensioni(nome, recensione) VALUES ('$nome', '$recensione')";
    $result = $conn->prepare($sql)->execute();

    if ($result) {
        $ri="Recensione salvata correttamente";
        header("Location: reviews.php");
        exit;

    } else {
        $ri="Errore nel salvataggio";
    }
}
?>