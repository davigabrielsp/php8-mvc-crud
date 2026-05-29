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
<body>
    
    <div class="container mt-5">
        <h1>Novo usuário</h1>

        <form action="?action=store" method="POST">

            <div class="mb-3">
                <label for="">nome</label>
                <input type="text" name="name" id="" class="form-control">
            </div>

            <div class="mb-3">
                <label for="">email</label>
                <input type="email" name="email" id="" class="form-control">
            </div>

            <button class="btn btn-primary">Salvar</button>

        </form>

    </div>

</body>
</html>