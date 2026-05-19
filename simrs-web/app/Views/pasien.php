<!DOCTYPE html>
<html>
<head>
    <title>SIMRS MINI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">SIMRS MINI</h3>
            <small class="text-muted"> Sistem Informasi Rumah Sakit</small>
        </div>
        <a href="<?= url_to('proses_logout') ?>" class="btn btn-danger">Logout</a>
    </div>

    <div class="card border-0 shadow rounded-4 mb-4">
        <div class="card-body">
            <form action="<?= url_to('pasien_simpan') ?>" method="post">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <input type="text"name="nama" class="form-control" placeholder="Nama Pasien">
                    </div>

                    <div class="col-md-4 mb-2">
                        <input type="text" name="no_hp" class="form-control" placeholder="No HP">
                    </div>

                    <div class="col-md-2 mb-2">
                        <select name="poli_id" class="form-control">
                            <option value="1">Poli umum</option>
                            <option value="2">Poli gigi</option>
                        </select>
                    </div>

                    <div class="col-md-2 mb-2">
                        <button class="btn btn-primary w-100">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow rounded-4">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Poli</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($pasien as $p): ?>
                    <tr>
                        <td><?= $p->nama ?></td>
                        <td><?= $p->no_hp ?></td>
                        <td><?= $p->nama_poli ?></td>
                        <td>
                            <a href="<?= url_to('pasien_hapus', $p->id) ?>"class="btn btn-sm btn-danger">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>