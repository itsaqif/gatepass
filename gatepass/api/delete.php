<?php require __DIR__.'/../config/db.php';$id=(int)($_GET['id']??0);$st=$pdo->prepare("DELETE FROM gate_passes WHERE id=?");$st->execute([$id]);header('Location: ../gate-passes.php');
