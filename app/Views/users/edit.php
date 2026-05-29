<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body class="container mt-5">
    <h1>Editar</h1>
    <form action="?action=update" method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">
    
        <div class="mb-3">
            <label for="">Nome</label>
            <input type="text" name="name" value="<?= $data['name'] ?>" class="form-control">
        </div>

        <div class="mb-3">
            <label for="">Email</label>
            <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control">
        </div>

        <button class="btn btn-primary">Salvar</button>

    </form>
</body>
</html>