<!DOCTYPE html>
<html>
<head>
    <title>Login SIMRS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-primary">
<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <h3 class="text-center fw-bold mb-1">SIMRS MINI</h3>
                    <p class="text-center text-muted mb-4">Login Sistem</p>

                    <form action="<?= url_to('proses_login') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="text" name="username" class="form-control mb-3" placeholder="Username">

                        <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>