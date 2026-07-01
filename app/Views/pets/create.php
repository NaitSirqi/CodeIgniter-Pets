<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Pet</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h2>Create Pet</h2>

        <form action="/pets/store" method="post" enctype="multipart/form-data">

            <input type="text" name="name" class="form-control mb-3" placeholder="Pet name" required>

            <input type="text" name="breed" class="form-control mb-3" placeholder="Breed" required>

            <input type="number" step="0.01" name="weight" class="form-control mb-3" placeholder="Weight" required>

            <input type="file" name="image" class="form-control mb-3" required>

            <button class="btn btn-success">Save</button>
            <a href="/pets" class="btn btn-secondary">Cancel</a>

        </form>

    </div>

</body>

</html>