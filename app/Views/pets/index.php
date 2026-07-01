<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pets</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between mb-4">

            <h2>Meus Pets</h2>

            <div>
                <a href="/pets/create" class="btn btn-success">Novo Pet</a>
                <a href="/logout" class="btn btn-danger">Sair</a>
            </div>

        </div>

        <div class="row">

            <?php foreach ($pets as $pet): ?>

                <div class="col-md-4">

                    <div class="card mb-4 shadow">

                        <img src="<?= base_url('uploads/pets/' . $pet['image']) ?>"
                             style="height:250px; object-fit:cover;">

                        <div class="card-body">

                            <h4><?= $pet['name'] ?></h4>

                            <p>Raça: <?= $pet['breed'] ?></p>

                            <p>Peso: <?= $pet['weight'] ?> kg</p>

                            <a href="/pets/edit/<?= $pet['id'] ?>" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <a href="/pets/delete/<?= $pet['id'] ?>" class="btn btn-danger btn-sm">
                                Deletar
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</body>

</html>