<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\PasienModel;

class ApiController extends ResourceController
{

   public function pasien_api()
    {
        $db = db_connect();

        $data = $db->query("
            SELECT pasien.*, poli.nama_poli
            FROM pasien
            JOIN poli
            ON poli.id = pasien.poli_id
        ")->getResult();

        return $this->response->setJSON($data);
    }

    public function store_pasien_api()
    {
        $model = new PasienModel();

        $json = $this->request->getJSON();

        $model->save([
            'nama' => $json->nama,
            'no_hp' => $json->no_hp,
            'poli_id' => $json->poli_id
        ]);

        return $this->response->setJSON([
            'message' => 'success'
        ]);
    }

}
