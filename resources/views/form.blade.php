<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulaire ajout categoy</title>
</head>
<body>
    <h2>Ajouter une categorie</h2>
    <form action="/category/add" method="POST">
        @csrf
        <div>
            <label for="">Nom de la categorie</label>
            <input type="text" name="nom">
        </div>
        <div>
            <label for="">description de la categorie</label>
            <textarea  name="description"></textarea>
        </div>
        <button type="submit">ajouter</button>
    </form>
</body>
</html>
