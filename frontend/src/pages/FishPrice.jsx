import React, { useState, useEffect } from 'react';
import { 
  DollarSign, 
  Plus, 
  Edit, 
  Trash2, 
  Search, 
  X, 
  Camera, 
  AlertCircle,
  CheckCircle,
  MapPin,
  Calendar
} from 'lucide-react';

export default function FishPrice({ user }) {
  const [prices, setPrices] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [searchQuery, setSearchQuery] = useState('');

  // Form State
  const [showModal, setShowModal] = useState(false);
  const [editId, setEditId] = useState(null);
  const [form, setForm] = useState({
    jenis_ikan: '',
    harga_per_kg: '',
    lokasi_pasar: '',
    tanggal_update: ''
  });
  const [fotoFile, setFotoFile] = useState(null);
  const [fotoPreview, setFotoPreview] = useState(null);
  const [saving, setSaving] = useState(false);

  const isAdmin = user?.role === 'admin';

  useEffect(() => {
    fetchPrices();
  }, []);

  const fetchPrices = async () => {
    try {
      const response = await fetch('/api/api.php?action=fish-price');
      const result = await response.json();
      if (result.success) {
        setPrices(result.data);
      } else {
        setError(result.message || 'Gagal mengambil data harga pasar.');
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
      jenis_ikan: '',
      harga_per_kg: '',
      lokasi_pasar: '',
      tanggal_update: new Date().toISOString().split('T')[0]
    });
    setFotoFile(null);
    setFotoPreview(null);
    setShowModal(true);
  };

  const handleOpenEdit = (item) => {
    setEditId(item.id);
    setForm({
      jenis_ikan: item.jenis_ikan,
      harga_per_kg: item.harga_per_kg,
      lokasi_pasar: item.lokasi_pasar,
      tanggal_update: item.tanggal_update
    });
    setFotoFile(null);
    setFotoPreview(item.foto ? `/uploads/${item.foto}` : null);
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
    formData.append('jenis_ikan', form.jenis_ikan);
    formData.append('harga_per_kg', form.harga_per_kg);
    formData.append('lokasi_pasar', form.lokasi_pasar);
    formData.append('tanggal_update', form.tanggal_update);
    if (fotoFile) {
      formData.append('foto', fotoFile);
    }

    let url = '/api/api.php?action=fish-price-create';
    if (editId) {
      url = '/api/api.php?action=fish-price-update';
      formData.append('id', editId);
    }

    try {
      const response = await fetch(url, {
        method: 'POST',
        body: formData
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Harga ikan pasar berhasil disimpan.');
        setShowModal(false);
        fetchPrices();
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
    if (!confirm('Apakah Anda yakin ingin menghapus data harga ikan ini?')) return;

    setError('');
    setSuccess('');

    try {
      const response = await fetch(`/api/api.php?action=fish-price-delete&id=${id}`, {
        method: 'POST'
      });
      const result = await response.json();

      if (result.success) {
        setSuccess(result.message || 'Harga ikan pasar berhasil dihapus.');
        fetchPrices();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        setError(result.message || 'Gagal menghapus data.');
      }
    } catch (err) {
      setError('Kesalahan koneksi saat menghapus data.');
    }
  };

  // Search Filter
  const filteredPrices = prices.filter(item => 
    item.jenis_ikan.toLowerCase().includes(searchQuery.toLowerCase()) ||
    item.lokasi_pasar.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <div className="space-y-6">
      {/* Page Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <span className="text-[#14B8A6] font-bold text-xs uppercase tracking-widest">INFORMASI PERDAGANGAN</span>
          <h1 className="text-3xl font-extrabold tracking-tight text-white mt-1">Harga Pasar Ikan</h1>
          <p className="text-slate-400 text-sm mt-1">Informasi harga ikan per kg di berbagai pasar tradisional di Kota Kupang ter-update.</p>
        </div>

        {isAdmin && (
          <button
            onClick={handleOpenCreate}
            className="inline-flex items-center justify-center gap-2 px-5 py-3 bg-gradient-to-r from-[#14B8A6] to-teal-500 hover:from-[#0D9488] hover:to-teal-600 text-white rounded-xl font-semibold shadow-lg shadow-teal-500/10 active:translate-y-0.5 transition-all text-sm shrink-0"
          >
            <Plus className="w-4 h-4" />
            Tambah Harga Baru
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
            placeholder="Cari ikan berdasarkan jenis atau lokasi pasar..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 pl-10 pr-4 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-[#14B8A6] transition-all text-sm"
          />
        </div>
      </div>

      {/* Grid displays of prices */}
      {loading ? (
        <div className="flex justify-center items-center py-20">
          <div className="w-10 h-10 border-4 border-[#14B8A6] border-t-transparent rounded-full animate-spin"></div>
        </div>
      ) : filteredPrices.length > 0 ? (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          {filteredPrices.map((item) => (
            <div key={item.id} className="bg-[#111827] border border-[#1F2937] rounded-2xl overflow-hidden group shadow-lg shadow-black/15 hover:border-slate-700 transition-all duration-300 flex flex-col justify-between">
              
              {/* Photo Header */}
              <div className="h-40 bg-[#0F172A] border-b border-[#1F2937] relative flex items-center justify-center overflow-hidden">
                {item.foto ? (
                  <img 
                    src={`/uploads/${item.foto}`} 
                    alt={item.jenis_ikan} 
                    className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  />
                ) : (
                  <div className="flex flex-col items-center justify-center text-slate-600">
                    <DollarSign className="w-10 h-10" />
                    <span className="text-xs text-slate-500 mt-2">Tidak ada foto</span>
                  </div>
                )}
              </div>

              {/* Card Contents */}
              <div className="p-5 flex-1 flex flex-col justify-between">
                <div>
                  <h3 className="text-base font-bold text-slate-100 group-hover:text-[#14B8A6] transition-colors">{item.jenis_ikan}</h3>
                  <div className="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400 mt-1.5 font-mono">
                    Rp {parseFloat(item.harga_per_kg).toLocaleString('id-ID')}
                    <span className="text-xs font-semibold text-slate-500 font-sans ml-1">/ Kg</span>
                  </div>

                  <div className="mt-4 space-y-2 text-xs text-slate-400 border-t border-[#1F2937]/50 pt-3">
                    <div className="flex items-center gap-1.5">
                      <MapPin className="w-3.5 h-3.5 text-slate-500 shrink-0" />
                      <span className="truncate text-slate-300">{item.lokasi_pasar}</span>
                    </div>
                    <div className="flex items-center gap-1.5">
                      <Calendar className="w-3.5 h-3.5 text-slate-500 shrink-0" />
                      <span className="text-slate-400">Update: {item.tanggal_update}</span>
                    </div>
                  </div>
                </div>

                {/* Actions (Admin Only) */}
                {isAdmin && (
                  <div className="mt-5 pt-4 border-t border-[#1F2937] flex gap-2">
                    <button
                      onClick={() => handleOpenEdit(item)}
                      className="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-blue-500/10 hover:bg-blue-500 text-blue-400 hover:text-white rounded-xl border border-blue-500/25 transition-all text-xs font-medium"
                    >
                      <Edit className="w-3.5 h-3.5" />
                      Edit
                    </button>
                    <button
                      onClick={() => handleDelete(item.id)}
                      className="inline-flex items-center justify-center p-2 bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white rounded-xl border border-rose-500/25 transition-all"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                )}
              </div>

            </div>
          ))}
        </div>
      ) : (
        <div className="bg-[#111827] border border-[#1F2937] rounded-2xl p-12 text-center text-slate-500">
          <DollarSign className="w-12 h-12 mx-auto mb-3 text-slate-600" />
          <p className="text-base font-semibold">Tidak Ada Harga Pasar Ditemukan</p>
          <p className="text-sm mt-1">Coba sesuaikan pencarian Anda atau masukkan harga baru.</p>
        </div>
      )}

      {/* CRUD Modal */}
      {showModal && (
        <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div className="bg-[#111827] border border-[#14B8A6]/30 w-full max-w-lg rounded-2xl shadow-2xl relative flex flex-col max-h-[90vh] overflow-hidden">
            
            {/* Modal Header */}
            <div className="p-5 border-b border-[#1F2937] flex items-center justify-between bg-[#0F172A]">
              <h3 className="font-bold text-lg text-slate-100 flex items-center gap-2">
                <DollarSign className="text-[#14B8A6] w-5 h-5" />
                {editId ? 'Edit Harga Ikan' : 'Tambah Harga Pasar Baru'}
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
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jenis Ikan</label>
                <input
                  type="text"
                  required
                  value={form.jenis_ikan}
                  onChange={(e) => setForm({...form, jenis_ikan: e.target.value})}
                  placeholder="Contoh: Kerapu, Kakap Merah"
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Harga Per Kg (Rp)</label>
                  <input
                    type="number"
                    required
                    value={form.harga_per_kg}
                    onChange={(e) => setForm({...form, harga_per_kg: e.target.value})}
                    placeholder="Contoh: 45000"
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Tanggal Update</label>
                  <input
                    type="date"
                    required
                    value={form.tanggal_update}
                    onChange={(e) => setForm({...form, tanggal_update: e.target.value})}
                    className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 text-sm focus:outline-none focus:border-[#14B8A6]"
                  />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Lokasi Pasar</label>
                <input
                  type="text"
                  required
                  value={form.lokasi_pasar}
                  onChange={(e) => setForm({...form, lokasi_pasar: e.target.value})}
                  placeholder="Contoh: Pasar Oeba, Pasar Kasih Naikoten"
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-2.5 px-4 text-slate-200 placeholder-slate-600 text-sm focus:outline-none focus:border-[#14B8A6]"
                />
              </div>

              {/* Upload Foto Ikan */}
              <div>
                <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Foto Ikan / Pasar (Max 2MB)</label>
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
                      id="upload-fish-file"
                      className="hidden"
                      onChange={handleFileChange}
                    />
                    <label 
                      htmlFor="upload-fish-file"
                      className="inline-flex px-4 py-2.5 bg-[#1F2937] hover:bg-[#374151] border border-[#334155] rounded-xl text-xs font-semibold text-slate-300 cursor-pointer select-none"
                    >
                      Pilih Foto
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
