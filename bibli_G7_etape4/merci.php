<?php require "header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <section>
            <h2>Merci !</h2>

            <div class="merci">
                <p>Merci <?php echo htmlspecialchars($_GET["nom"] ?? "visiteur"); ?>, votre message a bien été envoyé.</p>
            </div>
        </section>
    </main>
</body>
</html>
<?php require "footer.php"; ?>