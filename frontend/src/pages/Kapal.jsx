import React, { useState, useEffect } from 'react';
import { 
  Ship, 
  Plus, 
  Edit, 
  Trash2, 
  Search, 
  X, 
  Camera, 
  AlertCircle,
  CheckCircle,
  HelpCircle
} from 'lucide-react';

export default function Kapal({ user }) {
  const [kapal, setKapal] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [searchQuery, setSearchQuery] = useState('');

  // Form State
  const [showModal, setShowModal] = useState(false);
  const [editId, setEditId] = useState(null);
  const [form, setForm] = useState({
    nama_kapal: '',
    jenis_kapal: '',
    nama_kapten: '',
    status: 'Bersandar'
  });
  const [fotoFile, setFotoFile] = useState(null);
  const [fotoPreview, setFotoPreview] = useState(null);
  const [saving, setSaving] = useState(false);

  const isAdmin = user?.role === 'admin';

  useEffect(() => {
    fetchKapal();
  }, []);

  const fetchKapal = async () => {
    try {
      const response = await fetch('/api/api.php?action=kapal');
      const result = await response.json();
      if (result.success) {
        setKapal(result.data);
      } else {
        setError(result.message || 'Gagal mengambil data kapal.');
      }
    } catch (err) {
      setError('Terjadi kesalahan koneksi database.');
    } finally {
      setLoading(false);
    }
  };

  const handleOpenCreate = () => {
    setEditId(null);
    setForm({
      nama_kapal: '',
      jenis_kapal: '',
      nama_kapten: '',
      status: 'Bersandar'
    });
    setFotoFile(null);
    setFotoPreview(null);
    setShowModal(true);
  };

  const handleOpenEdit = (ship) => {
    setEditId(ship.id);
    setForm({
      nama_kapal: ship.nama_kapal,
      jenis_kapal: ship.jenis_kapal,
      nama_kapten: ship.nama_kapten,
      status: ship.status
    });
    setFotoFile(null);
    setFotoPreview(ship.foto ? `/uploads/${ship.foto}` : null);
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
    formData.append('nama_kapal', form.nama_kapal);
    formData.append('jenis_kapal', form.jenis_kapal);
    formData.append('nama_kapten', form.nama_kapten);
    formData.append('status', form.status);
    if (fotoFile) {
      formData.append('foto', fotoFile);
    }

    let url = '/api/api.php?action=kapal-create';
    if (editId) {
      url = '/api/api.php?action=kapal-update';
      formData.append('id', editId);
    }

    try {
      const response = await fetch(url, {
        method: 'POST', // Menggunakan POST untuk multipart-form (create & update)
        body: formData
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Data kapal berhasil disimpan.');
        setShowModal(false);
        fetchKapal();
        // Clear message after 3 seconds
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
    if (!confirm('Apakah Anda yakin ingin menghapus data kapal ini?')) return;

    setError('');
    setSuccess('');

    try {
      const response = await fetch(`/api/api.php?action=kapal-delete&id=${id}`, {
        method: 'POST'
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Kapal berhasil dihapus.');
        fetchKapal();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        setError(result.message || 'Gagal menghapus kapal.');
      }
    } catch (err) {
      setError('Kesalahan koneksi saat menghapus data.');
    }
  };

  // Search Filter
  const filteredKapal = kapal.filter(ship => 
    ship.nama_kapal.toLowerCase().includes(searchQuery.toLowerCase()) ||
    ship.jenis_kapal.toLowerCase().includes(searchQuery.toLowerCase()) ||
    ship.nama_kapten.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <div className="space-y-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span className="text-[#14B8A6] font-bold text-xs uppercase tracking-widest">SISTEM REGISTER</span>
          <h1 className="text-3xl font-extrabold tracking-tight text-white mt-1">Inventaris Kapal</h1>
          <p className="text-slate-400 text-sm mt-1">Daftar semua kapal penangkap ikan dan kapal komersial yang bersandar/berlayar.</p>
        </div>

        {isAdmin && (
          <button
            onClick={handleOpenCreate}
            className="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#14B8A6] to-teal-500 hover:from-[#0D9488] hover:to-teal-600 text-white rounded-xl font-semibold shadow-lg shadow-teal-500/10 active:translate-y-0.5 transition-all text-sm shrink-0"
          >
            <Plus className="w-4 h-4" />
            Tambah Kapal Baru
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

      {/* Control Board: Search */}
      <div className="bg-[#111827] border border-[#1F2937] p-4 rounded-2xl flex items-center gap-3">
        <div className="relative flex-1">
          <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
            <Search className="w-5 h-5" />
          </div>
          <input
            type="text"
            placeholder="Cari kapal berdasarkan nama, jenis, atau kapten..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 pl-10 pr-4 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-[#14B8A6] transition-all text-sm"
          />
        </div>
      </div>

      {/* Grid of Ships */}
      {loading ? (
        <div className="flex justify-center items-center py-20">
          <div className="w-10 h-10 border-4 border-[#14B8A6] border-t-transparent rounded-full animate-spin"></div>
        </div>
      ) : filteredKapal.length > 0 ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          {filteredKapal.map((ship) => {
            const statusColors = {
              'Berlayar': 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
              'Bersandar': 'bg-blue-500/10 text-blue-400 border border-blue-500/20',
              'Maintenance': 'bg-amber-500/10 text-amber-400 border border-amber-500/20'
            };

            return (
              <div key={ship.id} className="bg-[#111827] border border-[#1F2937] rounded-2xl overflow-hidden group shadow-lg shadow-black/10 flex flex-col hover:border-slate-700 transition-all duration-300">
                {/* Photo Header */}
                <div className="h-44 bg-[#0F172A] border-b border-[#1F2937] relative overflow-hidden flex items-center justify-center">
                  {ship.foto ? (
                    <img 
                      src={`/uploads/${ship.foto}`} 
                      alt={ship.nama_kapal} 
                      className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                  ) : (
                    <div className="flex flex-col items-center justify-center text-slate-600">
                      <Ship className="w-12 h-12" />
                      <span className="text-xs text-slate-500 mt-2">Tidak ada foto</span>
                    </div>
                  )}
                  {/* Status Overlay Badge */}
                  <span className={`absolute top-3 right-3 text-xs font-semibold px-2.5 py-1 rounded-full ${statusColors[ship.status] || 'bg-slate-500/10 text-slate-400 border border-slate-500/20'}`}>
                    {ship.status}
                  </span>
                </div>

                {/* Card Body */}
                <div className="p-5 flex-1 flex flex-col justify-between">
                  <div>
                    <h3 className="text-base font-bold text-slate-100 truncate group-hover:text-[#14B8A6] transition-colors">{ship.nama_kapal}</h3>
                    <p className="text-xs text-slate-500 font-mono mt-0.5">ID: SM-{ship.id}</p>
                    
                    <div className="mt-4 space-y-2 text-sm text-slate-400">
                      <div className="flex justify-between">
                        <span>Jenis:</span>
                        <span className="font-medium text-slate-300">{ship.jenis_kapal}</span>
                      </div>
                      <div className="flex justify-between">
                        <span>Kapten:</span>
                        <span className="font-medium text-slate-300 truncate max-w-[130px]">{ship.nama_kapten}</span>
                      </div>
                    </div>
                  </div>

                  {/* Actions (Admin Only) */}
                  {isAdmin && (
                    <div className="mt-5 pt-4 border-t border-[#1F2937] flex gap-2">
                      <button
                        onClick={() => handleOpenEdit(ship)}
                        className="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-blue-500/10 hover:bg-blue-500 text-blue-400 hover:text-white rounded-xl border border-blue-500/25 transition-all text-xs font-medium"
                      >
                        <Edit className="w-3.5 h-3.5" />
                        Edit
                      </button>
                      <button
                        onClick={() => handleDelete(ship.id)}
                        className="inline-flex items-center justify-center p-2 bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white rounded-xl border border-rose-500/25 transition-all"
                      >
                        <Trash2 className="w-3.5 h-3.5" />
                      </button>
                    </div>
                  )}
                </div>
              </div>
            );
          })}
        </div>
      ) : (
        <div className="bg-[#111827] border border-[#1F2937] rounded-2xl p-12 text-center text-slate-500">
          <Ship className="w-12 h-12 mx-auto mb-3 text-slate-600" />
          <p className="text-base font-semibold">Tidak Ada Kapal Ditemukan</p>
          <p className="text-sm mt-1">Coba sesuaikan pencarian Anda atau tambahkan kapal baru.</p>
        </div>
      )}

      {/* CRUD modal */}
      {showModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div className="bg-[#111827] border border-[#14B8A6]/30 w-full max-w-lg rounded-2xl shadow-2xl relative flex flex-col max-h-[90vh] overflow-hidden">
            
            {/* Modal Header */}
            <div className="p-5 border-b border-[#1F2937] flex items-center justify-between bg-[#0F172A]">
              <h3 className="font-bold text-lg text-slate-100 flex items-center gap-2">
                <Ship className="text-[#14B8A6] w-5 h-5" />
                {editId ? 'Edit Data Kapal' : 'Tambah Kapal Baru'}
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
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Kapal</label>
                <input
                  type="text"
                  required
                  value={form.nama_kapal}
                  onChange={(e) => setForm({...form, nama_kapal: e.target.value})}
                  placeholder="Contoh: KM Bahari Utama"
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jenis Kapal</label>
                  <input
                    type="text"
                    required
                    value={form.jenis_kapal}
                    onChange={(e) => setForm({...form, jenis_kapal: e.target.value})}
                    placeholder="Contoh: Penangkap Ikan"
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Status Operasional</label>
                  <select
                    value={form.status}
                    onChange={(e) => setForm({...form, status: e.target.value})}
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                  >
                    <option value="Bersandar">Bersandar</option>
                    <option value="Berlayar">Berlayar</option>
                    <option value="Maintenance">Maintenance</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Kapten Kapal</label>
                <input
                  type="text"
                  required
                  value={form.nama_kapten}
                  onChange={(e) => setForm({...form, nama_kapten: e.target.value})}
                  placeholder="Nama Lengkap Kapten"
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                />
              </div>

              {/* Upload Foto */}
              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Foto Kapal (Format JPG/PNG/WEBP, Max 2MB)</label>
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
                      id="upload-file"
                      className="hidden"
                      onChange={handleFileChange}
                    />
                    <label 
                      htmlFor="upload-file"
                      className="inline-flex px-4 py-2.5 bg-[#1F2937] hover:bg-[#374151] border border-[#334155] rounded-xl text-xs font-semibold text-slate-300 cursor-pointer select-none"
                    >
                      Pilih Foto
                    </label>
                    <p className="text-[10px] text-slate-500 mt-2">Biarkan kosong jika tidak ingin mengunggah/mengubah foto.</p>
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
