import React, { useState, useEffect } from 'react';
import { 
  Fish, 
  Plus, 
  Edit, 
  Trash2, 
  Search, 
  X, 
  Camera, 
  AlertCircle,
  CheckCircle,
  Calendar,
  Anchor
} from 'lucide-react';

export default function Tangkapan({ user }) {
  const [tangkapan, setTangkapan] = useState([]);
  const [kapal, setKapal] = useState([]); // Untuk select dropdown
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [searchQuery, setSearchQuery] = useState('');

  // Form State
  const [showModal, setShowModal] = useState(false);
  const [editId, setEditId] = useState(null);
  const [form, setForm] = useState({
    kapal_id: '',
    jenis_ikan: '',
    berat: '',
    tanggal_tangkap: '',
    lokasi_tangkap: ''
  });
  const [fotoFile, setFotoFile] = useState(null);
  const [fotoPreview, setFotoPreview] = useState(null);
  const [saving, setSaving] = useState(false);

  const isAdmin = user?.role === 'admin';

  useEffect(() => {
    fetchTangkapan();
    fetchKapalDropdown();
  }, []);

  const fetchTangkapan = async () => {
    try {
      const response = await fetch('/api/api.php?action=tangkapan');
      const result = await response.json();
      if (result.success) {
        setTangkapan(result.data);
      } else {
        setError(result.message || 'Gagal mengambil data tangkapan.');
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
    setEditId(null);
    setForm({
      kapal_id: kapal[0]?.id || '',
      jenis_ikan: '',
      berat: '',
      tanggal_tangkap: new Date().toISOString().split('T')[0],
      lokasi_tangkap: ''
    });
    setFotoFile(null);
    setFotoPreview(null);
    setShowModal(true);
  };

  const handleOpenEdit = (item) => {
    setEditId(item.id);
    setForm({
      kapal_id: item.kapal_id,
      jenis_ikan: item.jenis_ikan,
      berat: item.berat,
      tanggal_tangkap: item.tanggal_tangkap,
      lokasi_tangkap: item.lokasi_tangkap || ''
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
    formData.append('jenis_ikan', form.jenis_ikan);
    formData.append('berat', form.berat);
    formData.append('tanggal_tangkap', form.tanggal_tangkap);
    formData.append('lokasi_tangkap', form.lokasi_tangkap);
    if (fotoFile) {
      formData.append('foto_bukti', fotoFile);
    }

    let url = '/api/api.php?action=tangkapan-create';
    if (editId) {
      url = '/api/api.php?action=tangkapan-update';
      formData.append('id', editId);
    }

    try {
      const response = await fetch(url, {
        method: 'POST',
        body: formData
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Data tangkapan berhasil disimpan.');
        setShowModal(false);
        fetchTangkapan();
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
    if (!confirm('Apakah Anda yakin ingin menghapus data tangkapan ini?')) return;

    setError('');
    setSuccess('');

    try {
      const response = await fetch(`/api/api.php?action=tangkapan-delete&id=${id}`, {
        method: 'POST'
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Tangkapan berhasil dihapus.');
        fetchTangkapan();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        setError(result.message || 'Gagal menghapus data.');
      }
    } catch (err) {
      setError('Kesalahan koneksi saat menghapus data.');
    }
  };

  // Search Filter
  const filteredTangkapan = tangkapan.filter(item => 
    item.nama_kapal.toLowerCase().includes(searchQuery.toLowerCase()) ||
    item.jenis_ikan.toLowerCase().includes(searchQuery.toLowerCase()) ||
    (item.lokasi_tangkap || '').toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <div className="space-y-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span className="text-[#14B8A6] font-bold text-xs uppercase tracking-widest">LOG PENDARATAN HASIL LAUT</span>
          <h1 className="text-3xl font-extrabold tracking-tight text-white mt-1">Data Hasil Tangkapan</h1>
          <p className="text-slate-400 text-sm mt-1">Pencatatan jenis, berat, tanggal, dan lokasi tangkapan kapal di pelabuhan kupang.</p>
        </div>

        {isAdmin && (
          <button
            onClick={handleOpenCreate}
            className="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#14B8A6] to-teal-500 hover:from-[#0D9488] hover:to-teal-600 text-white rounded-xl font-semibold shadow-lg shadow-teal-500/10 active:translate-y-0.5 transition-all text-sm shrink-0"
          >
            <Plus className="w-4 h-4" />
            Catat Tangkapan Baru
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
            placeholder="Cari tangkapan berdasarkan kapal, jenis ikan, atau lokasi..."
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
      ) : filteredTangkapan.length > 0 ? (
        <div className="bg-[#111827] border border-[#1F2937] rounded-2xl overflow-hidden shadow-xl shadow-black/20">
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="border-b border-[#1F2937] text-slate-400 text-xs uppercase tracking-wider bg-[#0F172A]">
                  <th className="py-4 px-6">Foto Bukti</th>
                  <th className="py-4 px-6">Nama Kapal</th>
                  <th className="py-4 px-6">Jenis Ikan</th>
                  <th className="py-4 px-6">Berat (Kg)</th>
                  <th className="py-4 px-6">Tanggal Tangkap</th>
                  <th className="py-4 px-6">Lokasi Tangkap</th>
                  {isAdmin && <th className="py-4 px-6 text-center">Aksi</th>}
                </tr>
              </thead>
              <tbody className="divide-y divide-[#1F2937] text-sm">
                {filteredTangkapan.map((item) => (
                  <tr key={item.id} className="hover:bg-[#151f30] text-slate-300 transition-colors">
                    {/* Foto Bukti */}
                    <td className="py-3 px-6">
                      {item.foto_bukti ? (
                        <img 
                          src={`/uploads/${item.foto_bukti}`} 
                          alt="Bukti Tangkapan" 
                          className="w-14 h-10 object-cover rounded-lg border border-[#334155]"
                        />
                      ) : (
                        <div className="w-14 h-10 bg-[#1E293B] border border-dashed border-[#475569] rounded-lg flex items-center justify-center text-slate-500">
                          <Camera className="w-4 h-4" />
                        </div>
                      )}
                    </td>
                    <td className="py-4 px-6 font-semibold text-slate-200">{item.nama_kapal}</td>
                    <td className="py-4 px-6">{item.jenis_ikan}</td>
                    <td className="py-4 px-6 font-mono text-teal-400 font-medium">
                      {parseFloat(item.berat).toLocaleString('id-ID')} Kg
                    </td>
                    <td className="py-4 px-6 flex items-center gap-1.5 mt-1.5 border-0">
                      <Calendar className="w-3.5 h-3.5 text-slate-500" />
                      <span>{item.tanggal_tangkap}</span>
                    </td>
                    <td className="py-4 px-6 text-slate-400">{item.lokasi_tangkap || '-'}</td>
                    
                    {/* Action buttons (Admin Only) */}
                    {isAdmin && (
                      <td className="py-4 px-6 text-center">
                        <div className="inline-flex gap-2">
                          <button
                            onClick={() => handleOpenEdit(item)}
                            className="p-2 bg-blue-500/10 hover:bg-blue-500 text-blue-400 hover:text-white rounded-xl border border-blue-500/20 transition-colors"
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
                ))}
              </tbody>
            </table>
          </div>
        </div>
      ) : (
        <div className="bg-[#111827] border border-[#1F2937] rounded-2xl p-12 text-center text-slate-500">
          <Fish className="w-12 h-12 mx-auto mb-3 text-slate-600" />
          <p className="text-base font-semibold">Tidak Ada Data Tangkapan Ditemukan</p>
          <p className="text-sm mt-1">Coba sesuaikan pencarian Anda atau masukkan tangkapan baru.</p>
        </div>
      )}

      {/* CRUD Modal */}
      {showModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div className="bg-[#111827] border border-[#14B8A6]/30 w-full max-w-lg rounded-2xl shadow-2xl relative flex flex-col max-h-[90vh] overflow-hidden">
            
            {/* Modal Header */}
            <div className="p-5 border-b border-[#1F2937] flex items-center justify-between bg-[#0F172A]">
              <h3 className="font-bold text-lg text-slate-100 flex items-center gap-2">
                <Fish className="text-[#14B8A6] w-5 h-5" />
                {editId ? 'Edit Catatan Tangkapan' : 'Catat Tangkapan Baru'}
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
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kapal Penangkap</label>
                <select
                  required
                  value={form.kapal_id}
                  onChange={(e) => setForm({...form, kapal_id: e.target.value})}
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                >
                  <option value="" disabled>Pilih kapal yang mendaratkan ikan...</option>
                  {kapal.map((ship) => (
                    <option key={ship.id} value={ship.id}>{ship.nama_kapal} ({ship.jenis_kapal})</option>
                  ))}
                </select>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jenis Ikan</label>
                  <input
                    type="text"
                    required
                    value={form.jenis_ikan}
                    onChange={(e) => setForm({...form, jenis_ikan: e.target.value})}
                    placeholder="Contoh: Tuna, Tongkol"
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Berat Tangkapan (Kg)</label>
                  <input
                    type="number"
                    step="0.01"
                    required
                    value={form.berat}
                    onChange={(e) => setForm({...form, berat: e.target.value})}
                    placeholder="Berat dalam Kg"
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Tanggal Pendaratan</label>
                  <input
                    type="date"
                    required
                    value={form.tanggal_tangkap}
                    onChange={(e) => setForm({...form, tanggal_tangkap: e.target.value})}
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Lokasi Penangkapan</label>
                  <input
                    type="text"
                    value={form.lokasi_tangkap}
                    onChange={(e) => setForm({...form, lokasi_tangkap: e.target.value})}
                    placeholder="Contoh: Laut Timor"
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>
              </div>

              {/* Upload Foto Bukti */}
              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Foto Bukti / Hasil Laut (Max 2MB)</label>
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
                      id="upload-tangkapan-file"
                      className="hidden"
                      onChange={handleFileChange}
                    />
                    <label 
                      htmlFor="upload-tangkapan-file"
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
