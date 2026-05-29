<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>MVC</title>
</head>
<body>

<div class="container mt-5">
    <h1>Usuários</h1>

    <a href="?action=create" class="btn btn-primary mb-3">Novo</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th></th>
        </tr>
        <tbody>
            <?php foreach($users as $user):?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= $user['name'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td>
                        <a href="?action=edit&id=<?= $user['id'] ?>"
                        class="btn btn-warning btn-sm">Editar</a>
                        <a href="?action=delete&id=<?= $user['id'] ?>" class="btn btn-danger btn-sm">Remover</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
    
</body>
</html>