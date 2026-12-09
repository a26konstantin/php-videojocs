<?php require "header.php"; ?>

<h1>Afegir un videojoc</h1>

<form action="process.php" method="POST">

    <label for="title">Títol del videojoc</label>

    <input
        type="text"
        id="title"
        name="title"
        maxlength="150"
        required
    >

    <label for="genre">Gènere</label>

    <select
        id="genre"
        name="genre"
        required
    >
        <option value="">Selecciona un gènere</option>
        <option value="aventura">Aventura</option>
        <option value="estrategia">Estratègia</option>
        <option value="esports">Esports</option>
        <option value="rol">Rol</option>
    </select>

    <label for="status">Estat del videojoc</label>

    <select
        id="status"
        name="status"
        required
    >
        <option value="">Selecciona un estat</option>
        <option value="pending">Pendent de jugar</option>
        <option value="playing">Jugant</option>
        <option value="finished">Acabat</option>
    </select>

    <label for="description">Descripció</label>

    <textarea
        id="description"
        name="description"
        rows="5"
        required
    ></textarea>

    <button type="submit">
        Afegir a la col·lecció
    </button>

</form>

<?php include "footer.php"; ?>

