import React, { useState, useEffect } from 'react';
import { 
  Compass, 
  Plus, 
  Edit, 
  Trash2, 
  Search, 
  X, 
  Camera, 
  AlertCircle,
  CheckCircle,
  Clock,
  Coins
} from 'lucide-react';

export default function Parking({ user }) {
  const [parking, setParking] = useState([]);
  const [kapal, setKapal] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [searchQuery, setSearchQuery] = useState('');

  // Form State
  const [showModal, setShowModal] = useState(false);
  const [editId, setEditId] = useState(null);
  const [form, setForm] = useState({
    kapal_id: '',
    lokasi_parkir: '',
    waktu_masuk: '',
    waktu_keluar: '',
    status: 'Parkir',
    biaya: '0'
  });
  const [fotoFile, setFotoFile] = useState(null);
  const [fotoPreview, setFotoPreview] = useState(null);
  const [saving, setSaving] = useState(false);

  const isAdmin = user?.role === 'admin';

  useEffect(() => {
    fetchParking();
    fetchKapalDropdown();
  }, []);

  const fetchParking = async () => {
    try {
      const response = await fetch('/api/api.php?action=parking');
      const result = await response.json();
      if (result.success) {
        setParking(result.data);
      } else {
        setError(result.message || 'Gagal mengambil data parkir.');
      }
    } catch (err) {
      setError('Terjadi kesalahan koneksi database.');
    } finally {
      setLoading(false);
    }
  };

  const fetchKapalDropdown = async () => {
    try {
      const response = await fetch('/api/api.php?action=kapal');
      const result = await response.json();
      if (result.success) {
        setKapal(result.data);
      }
    } catch (err) {
      console.error('Gagal mengambil data kapal untuk dropdown:', err);
    }
  };

  const handleOpenCreate = () => {
    // Format current date-time for datetime-local input (YYYY-MM-DDTHH:MM)
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    const formattedNow = now.toISOString().slice(0, 16);

    setEditId(null);
    setForm({
      kapal_id: kapal[0]?.id || '',
      lokasi_parkir: '',
      waktu_masuk: formattedNow,
      waktu_keluar: '',
      status: 'Parkir',
      biaya: '0'
    });
    setFotoFile(null);
    setFotoPreview(null);
    setShowModal(true);
  };

  const handleOpenEdit = (item) => {
    setEditId(item.id);
    // Parse times
    const formatTime = (timeStr) => {
      if (!timeStr) return '';
      return timeStr.replace(' ', 'T').slice(0, 16);
    };

    setForm({
      kapal_id: item.kapal_id,
      lokasi_parkir: item.lokasi_parkir,
      waktu_masuk: formatTime(item.waktu_masuk),
      waktu_keluar: formatTime(item.waktu_keluar),
      status: item.status,
      biaya: item.biaya
    });
    setFotoFile(null);
    setFotoPreview(item.foto_bukti ? `/uploads/${item.foto_bukti}` : null);
    setShowModal(true);
  };

  const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
      setFotoFile(file);
      setFotoPreview(URL.createObjectURL(file));
    }
  };

  const handleFormSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setSuccess('');
    setSaving(true);

    const formData = new FormData();
    formData.append('kapal_id', form.kapal_id);
    formData.append('lokasi_parkir', form.lokasi_parkir);
    formData.append('waktu_masuk', form.waktu_masuk.replace('T', ' '));
    if (form.waktu_keluar) {
      formData.append('waktu_keluar', form.waktu_keluar.replace('T', ' '));
    }
    formData.append('status', form.status);
    formData.append('biaya', form.biaya);
    if (fotoFile) {
      formData.append('foto_bukti', fotoFile);
    }

    let url = '/api/api.php?action=parking-create';
    if (editId) {
      url = '/api/api.php?action=parking-update';
      formData.append('id', editId);
    }

    try {
      const response = await fetch(url, {
        method: 'POST',
        body: formData
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Data parkir berhasil disimpan.');
        setShowModal(false);
        fetchParking();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        setError(result.message || 'Gagal menyimpan data.');
      }
    } catch (err) {
      setError('Kesalahan jaringan saat menyimpan data.');
    } finally {
      setSaving(false);
    }
  };

  const handleDelete = async (id) => {
    if (!confirm('Apakah Anda yakin ingin menghapus data parkir ini?')) return;

    setError('');
    setSuccess('');

    try {
      const response = await fetch(`/api/api.php?action=parking-delete&id=${id}`, {
        method: 'POST'
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Data parkir berhasil dihapus.');
        fetchParking();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        setError(result.message || 'Gagal menghapus data.');
      }
    } catch (err) {
      setError('Kesalahan koneksi saat menghapus data.');
    }
  };

  // Search Filter
  const filteredParking = parking.filter(item => 
    item.nama_kapal.toLowerCase().includes(searchQuery.toLowerCase()) ||
    item.lokasi_parkir.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <div className="space-y-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span className="text-[#14B8A6] font-bold text-xs uppercase tracking-widest">SISTEM TARIF & SANDAR</span>
          <h1 className="text-3xl font-extrabold tracking-tight text-white mt-1">Manajemen Parkir Kapal</h1>
          <p className="text-slate-400 text-sm mt-1">Pencatatan waktu bersandar kapal, alokasi dermaga, dan penagihan biaya sandar.</p>
        </div>

        {isAdmin && (
          <button
            onClick={handleOpenCreate}
            className="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#14B8A6] to-teal-500 hover:from-[#0D9488] hover:to-teal-600 text-white rounded-xl font-semibold shadow-lg shadow-teal-500/10 active:translate-y-0.5 transition-all text-sm shrink-0"
          >
            <Plus className="w-4 h-4" />
            Catat Parkir Baru
          </button>
        )}
      </div>

      {/* Notifications */}
      {error && (
        <div className="p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm flex items-start gap-3">
          <AlertCircle className="w-5 h-5 shrink-0 mt-0.5" />
          <span>{error}</span>
        </div>
      )}

      {success && (
        <div className="p-4 rounded-xl bg-teal-500/10 border border-teal-500/20 text-teal-400 text-sm flex items-start gap-3">
          <CheckCircle className="w-5 h-5 shrink-0 mt-0.5" />
          <span>{success}</span>
        </div>
      )}

      {/* Control Board */}
      <div className="bg-[#111827] border border-[#1F2937] p-4 rounded-2xl flex items-center gap-3">
        <div className="relative flex-1">
          <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
            <Search className="w-5 h-5" />
          </div>
          <input
            type="text"
            placeholder="Cari parkir berdasarkan nama kapal atau lokasi dermaga..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 pl-10 pr-4 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-[#14B8A6] transition-all text-sm"
          />
        </div>
      </div>

      {/* Data Table */}
      {loading ? (
        <div className="flex justify-center items-center py-20">
          <div className="w-10 h-10 border-4 border-[#14B8A6] border-t-transparent rounded-full animate-spin"></div>
        </div>
      ) : filteredParking.length > 0 ? (
        <div className="bg-[#111827] border border-[#1F2937] rounded-2xl overflow-hidden shadow-xl shadow-black/20">
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="border-b border-[#1F2937] text-slate-400 text-xs uppercase tracking-wider bg-[#0F172A]">
                  <th className="py-4 px-6">Foto Bukti</th>
                  <th className="py-4 px-6">Nama Kapal</th>
                  <th className="py-4 px-6">Lokasi Dermaga</th>
                  <th className="py-4 px-6">Waktu Masuk</th>
                  <th className="py-4 px-6">Waktu Keluar</th>
                  <th className="py-4 px-6">Status</th>
                  <th className="py-4 px-6">Biaya Sandar</th>
                  {isAdmin && <th className="py-4 px-6 text-center">Aksi</th>}
                </tr>
              </thead>
              <tbody className="divide-y divide-[#1F2937] text-sm">
                {filteredParking.map((item) => {
                  const isParked = item.status === 'Parkir';
                  return (
                    <tr key={item.id} className="hover:bg-[#151f30] text-slate-300 transition-colors">
                      <td className="py-3 px-6">
                        {item.foto_bukti ? (
                          <img 
                            src={`/uploads/${item.foto_bukti}`} 
                            alt="Bukti Sandar" 
                            className="w-14 h-10 object-cover rounded-lg border border-[#334155]"
                          />
                        ) : (
                          <div className="w-14 h-10 bg-[#1E293B] border border-dashed border-[#475569] rounded-lg flex items-center justify-center text-slate-500">
                            <Camera className="w-4 h-4" />
                          </div>
                        )}
                      </td>
                      <td className="py-4 px-6 font-semibold text-slate-200">{item.nama_kapal}</td>
                      <td className="py-4 px-6 font-medium">{item.lokasi_parkir}</td>
                      <td className="py-4 px-6">
                        <div className="flex items-center gap-1 text-slate-300">
                          <Clock className="w-3.5 h-3.5 text-slate-500" />
                          <span>{item.waktu_masuk}</span>
                        </div>
                      </td>
                      <td className="py-4 px-6">
                        {item.waktu_keluar ? (
                          <div className="flex items-center gap-1 text-slate-400">
                            <Clock className="w-3.5 h-3.5 text-slate-600" />
                            <span>{item.waktu_keluar}</span>
                          </div>
                        ) : (
                          <span className="text-slate-500 italic">-</span>
                        )}
                      </td>
                      <td className="py-4 px-6">
                        <span className={`px-2.5 py-0.5 rounded-full text-xs font-semibold ${
                          isParked 
                            ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' 
                            : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'
                        }`}>
                          {item.status}
                        </span>
                      </td>
                      <td className="py-4 px-6 font-mono font-semibold text-teal-400">
                        Rp {parseFloat(item.biaya).toLocaleString('id-ID')}
                      </td>
                      
                      {isAdmin && (
                        <td className="py-4 px-6 text-center">
                          <div className="inline-flex gap-2">
                            <button
                              onClick={() => handleOpenEdit(item)}
                              className="p-2 bg-blue-500/10 hover:bg-blue-500 text-blue-400 hover:text-white rounded-xl border border-blue-500/20 transition-colors"
                              title="Checkout / Edit"
                            >
                              <Edit className="w-4 h-4" />
                            </button>
                            <button
                              onClick={() => handleDelete(item.id)}
                              className="p-2 bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white rounded-xl border border-rose-500/20 transition-colors"
                            >
                              <Trash2 className="w-4 h-4" />
                            </button>
                          </div>
                        </td>
                      )}
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>
        </div>
      ) : (
        <div className="bg-[#111827] border border-[#1F2937] rounded-2xl p-12 text-center text-slate-500">
          <Compass className="w-12 h-12 mx-auto mb-3 text-slate-600" />
          <p className="text-base font-semibold">Tidak Ada Data Parkir Ditemukan</p>
          <p className="text-sm mt-1">Coba sesuaikan pencarian Anda atau catat sandar kapal baru.</p>
        </div>
      )}

      {/* CRUD Modal */}
      {showModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div className="bg-[#111827] border border-[#14B8A6]/30 w-full max-w-lg rounded-2xl shadow-2xl relative flex flex-col max-h-[90vh] overflow-hidden">
            
            {/* Modal Header */}
            <div className="p-5 border-b border-[#1F2937] flex items-center justify-between bg-[#0F172A]">
              <h3 className="font-bold text-lg text-slate-100 flex items-center gap-2">
                <Compass className="text-[#14B8A6] w-5 h-5" />
                {editId ? 'Edit Catatan Parkir' : 'Catat Sandar Kapal Baru'}
              </h3>
              <button 
                onClick={() => setShowModal(false)}
                className="text-slate-400 hover:text-slate-200"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Modal Body */}
            <form onSubmit={handleFormSubmit} className="p-6 overflow-y-auto space-y-4 flex-1">
              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Pilih Kapal</label>
                <select
                  required
                  value={form.kapal_id}
                  onChange={(e) => setForm({...form, kapal_id: e.target.value})}
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                >
                  <option value="" disabled>Pilih kapal yang sandar...</option>
                  {kapal.map((ship) => (
                    <option key={ship.id} value={ship.id}>{ship.nama_kapal} ({ship.status})</option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Lokasi Sandar / Dermaga</label>
                <input
                  type="text"
                  required
                  value={form.lokasi_parkir}
                  onChange={(e) => setForm({...form, lokasi_parkir: e.target.value})}
                  placeholder="Contoh: Dermaga A-3, Zona Barat"
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Waktu Masuk</label>
                  <input
                    type="datetime-local"
                    required
                    value={form.waktu_masuk}
                    onChange={(e) => setForm({...form, waktu_masuk: e.target.value})}
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Waktu Keluar</label>
                  <input
                    type="datetime-local"
                    value={form.waktu_keluar}
                    onChange={(e) => setForm({...form, waktu_keluar: e.target.value})}
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Status Parkir</label>
                  <select
                    value={form.status}
                    onChange={(e) => setForm({...form, status: e.target.value})}
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                  >
                    <option value="Parkir">Parkir (Sedang Sandar)</option>
                    <option value="Selesai">Selesai (Sudah Keluar)</option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Biaya Sandar (Rp)</label>
                  <div className="relative">
                    <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500 font-semibold text-sm">
                      Rp
                    </div>
                    <input
                      type="number"
                      required
                      value={form.biaya}
                      onChange={(e) => setForm({...form, biaya: e.target.value})}
                      placeholder="Contoh: 50000"
                      className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 pl-10 pr-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                    />
                  </div>
                </div>
              </div>

              {/* Upload Foto Bukti */}
              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Foto Bukti Sandar (Max 2MB)</label>
                <div className="flex gap-4 items-center">
                  <div className="w-24 h-24 border border-dashed border-slate-600 rounded-xl flex items-center justify-center bg-[#0F172A] overflow-hidden shrink-0">
                    {fotoPreview ? (
                      <img src={fotoPreview} alt="Preview" className="w-full h-full object-cover" />
                    ) : (
                      <Camera className="w-8 h-8 text-slate-600" />
                    )}
                  </div>
                  <div className="flex-1">
                    <input
                      type="file"
                      accept="image/*"
                      id="upload-parking-file"
                      className="hidden"
                      onChange={handleFileChange}
                    />
                    <label 
                      htmlFor="upload-parking-file"
                      className="inline-flex px-4 py-2.5 bg-[#1F2937] hover:bg-[#374151] border border-[#334155] rounded-xl text-xs font-semibold text-slate-300 cursor-pointer select-none"
                    >
                      Pilih Foto Bukti
                    </label>
                    <p className="text-[10px] text-slate-500 mt-2">Format: JPG, PNG, WEBP. Lewatkan jika tidak ada foto.</p>
                  </div>
                </div>
              </div>

              {/* Modal Actions */}
              <div className="pt-4 border-t border-[#1F2937] flex justify-end gap-3 bg-[#0F172A]/50 -mx-6 -mb-6 p-4">
                <button
                  type="button"
                  onClick={() => setShowModal(false)}
                  className="px-4 py-2.5 bg-[#1F2937] hover:bg-[#374151] rounded-xl text-slate-300 font-semibold text-sm transition-colors"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  disabled={saving}
                  className="px-5 py-2.5 bg-gradient-to-r from-[#14B8A6] to-teal-500 hover:from-[#0D9488] hover:to-teal-600 text-white font-semibold text-sm rounded-xl transition-colors shadow-lg shadow-teal-500/10"
                >
                  {saving ? 'Menyimpan...' : 'Simpan Data'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
