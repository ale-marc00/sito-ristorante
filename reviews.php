<?php
include("connessione.php");
include("header.php");

$sql = "SELECT nome, recensione FROM recensioni ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();

$recensioni = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="home">
    <section class="home1">
        <div class="recapiti1">
            <h2>Recensioni</h2>
        </div>

        <div class="recenzioni">
            <div class="recapiti2">
                <h3>Compila questo form:</h3>
                <form method="post" action="salva.php">
                    <label for="nome"><b>Nome:</b></label><br>
                    <input type="text" id="nome" name="nome" placeholder="Nome"><br><br>

                    <label for="rec"><b>Recensione:</b></label><br>
                    <textarea id="rec" name="rec" placeholder="Scrivi qui" rows="6"></textarea><br><br>

                    <button type="submit">Invia</button>
                </form>
            </div>

            <div class="recapiti3">
                <?php foreach ($recensioni as $recensione) { ?>
                    <div class="recapiti">
                        <h4><?php echo htmlspecialchars($recensione['nome']); ?></h4>
                        <p><?php echo htmlspecialchars($recensione['recensione']); ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <?php include("aside.php"); ?>
</div>

<?php include("footer.php"); ?>