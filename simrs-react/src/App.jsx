import { useEffect, useState } from "react";
import "bootstrap/dist/css/bootstrap.min.css";

function App() {

  const [pasien, setPasien] = useState([]);
  const [form, setForm] = useState({
    nama: "",
    no_hp: "",
    poli_id: 1
  });

  const getPasien = async () => {
    const res = await fetch("http://localhost:8080/api/pasien");
    setPasien(await res.json());
  };

  useEffect(() => {
    getPasien();
  }, []);

  const handleChange = (e) => {
    setForm({
      ...form,
      [e.target.name]: e.target.value
    });
  };

  const simpanData = async (e) => {
    e.preventDefault();

    await fetch("http://localhost:8080/api/store", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(form)
    });

    getPasien();

    setForm({
      nama: "",
      no_hp: "",
      poli_id: 1
    });
  };

  return (
    <div className="container py-4">
      <h2 className="mb-4">SIMRS MOBILE</h2>
      <form onSubmit={simpanData} className="card p-3 mb-4 shadow">
        <input type="text" name="nama" className="form-control mb-2" placeholder="Nama" value={form.nama} onChange={handleChange}/>

        <input type="text" name="no_hp" className="form-control mb-2" placeholder="No HP" value={form.no_hp} onChange={handleChange}/>

        <select name="poli_id" className="form-control mb-2" value={form.poli_id} onChange={handleChange}>
          <option value="1">Poli Umum</option>
          <option value="2">Poli Gigi</option>
        </select>

        <button className="btn btn-primary">Simpan</button>
      </form>

      <table className="table table-bordered">
        <thead>
          <tr>
            <th>Nama</th>
            <th>No HP</th>
            <th>Poli</th>
          </tr>
        </thead>
        <tbody>
          {pasien.map((p, i) => (
            <tr key={i}>
              <td>{p.nama}</td>
              <td>{p.no_hp}</td>
              <td>{p.nama_poli}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

export default App;