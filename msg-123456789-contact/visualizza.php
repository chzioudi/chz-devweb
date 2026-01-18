<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include "../config/config.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM contact WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultat = $stmt->get_result();
} else {
    die("ID non valido o mancante.");
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Messaggio Cliente</title>
    <style>
   
    body {
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(to right, #f8f9fa, #e9ecef);
        color: #333;
    }

    .container {
        max-width: 800px;
        margin: 60px auto;
        background-color: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .intestazione h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }
    .intestazione h2 span{
        color: #007b5e;}

    .sotto-info {
        margin-top: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #dee2e6;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        font-size: 16px;
        color: #495057;
    }

    .sotto-info span {
        font-weight: 600;
    }

    .messaggio {
        margin-top: 30px;
        font-size: 18px;
        line-height: 1.7;
        color: #212529;
        position: relative;
    }
    @media (max-width: 768px) {
        .container {
            margin: 20px;
            padding: 20px;
        }

        .sotto-info {
            flex-direction: column;
            gap: 10px;
        }

        .messaggio::before {
            left: -25px;
        }
    }
</style>

</head>
<body>
    <div class="container">
        <?php if ($resultat->num_rows > 0): 
            $row = $resultat->fetch_assoc(); ?>
            
            <div class="intestazione">
                <h2>Cliente:<span> <?php echo htmlspecialchars($row['nome']) . " " . htmlspecialchars($row['cognome']); ?></span></h2>
            </div>

            <div class="sotto-info">
                <span><strong>Oggetto:</strong> <?php echo htmlspecialchars($row['oggetto']); ?></span>
                <span><strong>Telefono:</strong> <?php echo htmlspecialchars($row['tel']); ?></span>
                <span><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></span>
            </div>

            <div class="messaggio">
                <p><?php echo nl2br(htmlspecialchars($row['msg'])); ?></p>
            </div>
        
        <?php else: ?>
            <p>Nessun contatto trovato.</p>
        <?php endif; ?>
    </div>
</body>
</html>
