

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teatro</title>
    <link rel="stylesheet" type="text/css" href="../style/tarjetas.css">
    <style>
        .teatro-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .teatro-card {
            max-width: 600px;
            text-align: center;

            background: linear-gradient(135deg, #2c5364, #203a43);
            padding: 30px;
            border-radius: 15px;

            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        .teatro-card h1 {
            margin-bottom: 15px;
        }

        .teatro-card p {
            margin: 10px 0;
            font-size: 16px;
            color: #ddd;
        }

        .teatro-card img {
            margin-top: 20px;
            width: 100%;
            border-radius: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <?php include_once("../components/headerInt.php"); ?>

<section class="teatro-container">

    <div class="teatro-card">
        <h1>Teatro y Obras</h1>

        <p>
            Actualmente no he tenido la oportunidad de asistir a obras de teatro,
            pero es algo que me gustaría explorar en el futuro.
        </p>

        <p>
            El teatro es una forma de arte muy interesante que combina actuación,
            escenografía y emoción en vivo.
        </p>

        <img src="../img/teatro.jpg" alt="Imagen de teatro">

    </div>

</section>

<?php include_once("../components/footer.php"); ?>

</body>
</html>