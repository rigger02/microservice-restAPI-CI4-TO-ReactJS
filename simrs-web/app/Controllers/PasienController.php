<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PasienModel;
use App\Models\PoliModel;

class PasienController extends BaseController
{
    public function __construct()
    {
        if(!session()->get('login'))
        {
            header('Location: /');
            exit;
        }
    }

    public function index()
    {
        $db = db_connect();

        $data['pasien'] = $db->query("
            SELECT pasien.*, poli.nama_poli
            FROM pasien
            JOIN poli
            ON poli.id = pasien.poli_id
        ")->getResult();

        return view('pasien', $data);
    }

    public function store()
    {
        $model = new PasienModel();

        $model->save([
            'nama' => $this->request->getPost('nama'),
            'no_hp' => $this->request->getPost('no_hp'),
            'poli_id' => $this->request->getPost('poli_id')
        ]);

        return redirect()->route('pasien_index');
    }

    public function delete($id)
    {
        $model = new PasienModel();

        $model->delete($id);

        return redirect()->route('pasien_index');
    }
}
