<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Pet</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2>Edit Pet</h2>

        <form action="/pets/update/<?= $pet['id'] ?>" method="post" enctype="multipart/form-data">

            <input type="text" name="name" value="<?= $pet['name'] ?>" class="form-control mb-3">

            <input type="text" name="breed" value="<?= $pet['breed'] ?>" class="form-control mb-3">

            <input type="number" step="0.01" name="weight" value="<?= $pet['weight'] ?>" class="form-control mb-3">

            <input type="file" name="image" class="form-control mb-3">

            <button class="btn btn-primary">Salvar</button>

        </form>

    </div>

</body>

</html>