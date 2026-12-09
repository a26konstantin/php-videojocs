

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>La meva col·lecció de videojocs</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            line-height: 1.5;
        }

        nav {
            margin-bottom: 30px;
        }

        nav a {
            margin-right: 20px;
        }

        .game {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            cursor: pointer;
        }

        .finished {
            color: green;
            font-weight: bold;
        }

        .playing {
            color: blue;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <nav>
        <a href="index.php">La meva col·lecció</a>
        <a href="form.php">Afegir videojoc</a>
    </nav>

    <main>