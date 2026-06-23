import React, { useState, useEffect } from 'react';
import { 
  Ship, 
  Fish, 
  Anchor, 
  CloudSun, 
  Wind, 
  Droplets, 
  Thermometer, 
  AlertTriangle, 
  ShieldCheck, 
  Activity, 
  Clock 
} from 'lucide-react';
import { 
  AreaChart, 
  Area, 
  XAxis, 
  YAxis, 
  CartesianGrid, 
  Tooltip, 
  ResponsiveContainer 
} from 'recharts';

export default function Dashboard() {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const fetchDashboardData = async () => {
    try {
      const response = await fetch('/api/api.php?action=dashboard');
      const result = await response.json();
      if (result.success) {
        setData(result.data);
      } else {
        setError(result.message || 'Gagal memuat data dashboard.');
      }
    } catch (err) {
      setError('Terjadi kesalahan koneksi ke server.');
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="flex flex-col items-center justify-center min-h-[60vh] gap-4">
        <div className="w-12 h-12 border-4 border-[#14B8A6] border-t-transparent rounded-full animate-spin"></div>
        <p className="text-slate-400 text-sm">Memuat data real-time...</p>
      </div>
    );
  }

  if (error) {
    return (
      <div className="p-6 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 max-w-xl mx-auto mt-10 text-center">
        <AlertTriangle className="w-12 h-12 mx-auto mb-3" />
        <h3 className="font-semibold text-lg">Gagal Memuat Data</h3>
        <p className="text-sm mt-1">{error}</p>
        <button 
          onClick={fetchDashboardData}
          className="mt-4 px-5 py-2 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-sm font-semibold transition-colors"
        >
          Coba Lagi
        </button>
      </div>
    );
  }

  // Pre-process chart data
  // If we have catch history, we map it. If not, we use mock default week data
  const rawCatch = data?.latestCatch || [];
  const chartData = rawCatch.length > 0 
    ? [...rawCatch].reverse().map(item => ({
        name: item.jenis_ikan,
        berat: parseFloat(item.berat),
        kapal: item.nama_kapal
      }))
    : [
        { name: 'Senin', berat: 500 },
        { name: 'Selasa', berat: 700 },
        { name: 'Rabu', berat: 450 },
        { name: 'Kamis', berat: 900 },
        { name: 'Jumat', berat: 650 },
        { name: 'Sabtu', berat: 800 },
        { name: 'Minggu', berat: 550 }
      ];

  const totalKapal = data?.totalKapal || 0;
  const kapalAktif = data?.kapalAktif || 0;
  const kapalBersandar = totalKapal - kapalAktif;
  const totalTangkapan = data?.totalTangkapan || 0;
  const cuaca = data?.cuaca || { suhu: 31, kondisi: 'Cerah Berawan', kecepatan_angin: '16 Km/Jam', kelembapan: '72%' };

  return (
    <div className="space-y-8 animate-fade-in">
      {/* Title Header */}
      <div>
        <span className="text-[#14B8A6] font-bold text-xs uppercase tracking-widest">NAVIGASI & MONITORING</span>
        <h1 className="text-3xl font-extrabold tracking-tight text-white mt-1">Dashboard Kontrol Utama</h1>
        <p className="text-slate-400 text-sm mt-1">Status pelabuhan, aktivitas kapal, dan hasil laut terkini Kota Kupang.</p>
      </div>

      {/* Stats Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
        {/* Card 1: Total Kapal */}
        <div className="bg-[#111827] border border-[#1F2937] p-6 rounded-2xl relative overflow-hidden group shadow-lg shadow-black/20">
          <div className="absolute top-0 right-0 p-6 opacity-10 text-[#14B8A6] transition-transform duration-300 group-hover:scale-110">
            <Anchor className="w-16 h-16" />
          </div>
          <p className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Kapal Terdaftar</p>
          <h3 className="text-3xl font-bold mt-2 text-slate-100">{totalKapal} <span className="text-sm font-normal text-slate-500">Unit</span></h3>
          <div className="mt-4 flex items-center gap-2 text-xs">
            <span className="px-2 py-0.5 rounded-full bg-teal-500/10 text-teal-400 font-semibold">{kapalAktif} Berlayar</span>
            <span className="px-2 py-0.5 rounded-full bg-slate-500/10 text-slate-400 font-semibold">{kapalBersandar} Bersandar</span>
          </div>
        </div>

        {/* Card 2: Kapal Berlayar */}
        <div className="bg-[#111827] border border-[#1F2937] p-6 rounded-2xl relative overflow-hidden group shadow-lg shadow-black/20">
          <div className="absolute top-0 right-0 p-6 opacity-10 text-cyan-400 transition-transform duration-300 group-hover:scale-110">
            <Ship className="w-16 h-16" />
          </div>
          <p className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kapal Berlayar Aktif</p>
          <h3 className="text-3xl font-bold mt-2 text-cyan-400">{kapalAktif} <span className="text-sm font-normal text-slate-500">Unit</span></h3>
          <div className="mt-4 flex items-center gap-1.5 text-xs text-slate-400">
            <Activity className="w-3.5 h-3.5 text-cyan-400 animate-pulse" />
            <span>Sedang dipantau via GPS/AIS</span>
          </div>
        </div>

        {/* Card 3: Total Tangkapan */}
        <div className="bg-[#111827] border border-[#1F2937] p-6 rounded-2xl relative overflow-hidden group shadow-lg shadow-black/20">
          <div className="absolute top-0 right-0 p-6 opacity-10 text-teal-400 transition-transform duration-300 group-hover:scale-110">
            <Fish className="w-16 h-16" />
          </div>
          <p className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Volume Tangkapan</p>
          <h3 className="text-3xl font-bold mt-2 text-teal-400">{totalTangkapan.toLocaleString('id-ID')} <span className="text-sm font-normal text-slate-500">Kg</span></h3>
          <div className="mt-4 flex items-center gap-1.5 text-xs text-slate-400">
            <Clock className="w-3.5 h-3.5 text-teal-400" />
            <span>Tangkapan tervalidasi</span>
          </div>
        </div>

        {/* Weather Card Widget */}
        <div className="bg-gradient-to-br from-[#151f32] to-[#111827] border border-[#1F2937] p-6 rounded-2xl shadow-lg relative overflow-hidden">
          <div className="absolute top-[-20%] right-[-10%] w-[100px] h-[100px] rounded-full bg-teal-500/10 blur-[30px]" />
          <div className="flex items-center justify-between">
            <div>
              <p className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Cuaca Pelabuhan</p>
              <h4 className="text-xl font-bold mt-1 text-slate-200">{cuaca.kondisi}</h4>
            </div>
            <CloudSun className="w-10 h-10 text-amber-400 shrink-0" />
          </div>

          <div className="grid grid-cols-3 gap-2 mt-4 pt-4 border-t border-[#1F2937]/50 text-center">
            <div>
              <div className="flex justify-center text-orange-400 mb-1">
                <Thermometer className="w-4 h-4" />
              </div>
              <span className="text-slate-400 text-[10px] block uppercase">Suhu</span>
              <span className="text-xs font-bold text-slate-200">{Math.round(cuaca.suhu)}°C</span>
            </div>
            <div>
              <div className="flex justify-center text-teal-400 mb-1">
                <Wind className="w-4 h-4" />
              </div>
              <span className="text-slate-400 text-[10px] block uppercase">Angin</span>
              <span className="text-xs font-bold text-slate-200">{cuaca.kecepatan_angin}</span>
            </div>
            <div>
              <div className="flex justify-center text-cyan-400 mb-1">
                <Droplets className="w-4 h-4" />
              </div>
              <span className="text-slate-400 text-[10px] block uppercase">Lembap</span>
              <span className="text-xs font-bold text-slate-200">{cuaca.kelembapan}</span>
            </div>
          </div>
        </div>
      </div>

      {/* Main Grid: Charts & Lists */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Chart Column */}
        <div className="bg-[#111827] border border-[#1F2937] p-6 rounded-2xl lg:col-span-2 shadow-lg shadow-black/20">
          <div className="flex items-center justify-between mb-6">
            <div>
              <h3 className="text-lg font-bold text-slate-100">Grafik Hasil Tangkapan</h3>
              <p className="text-xs text-slate-400 mt-0.5">Visualisasi volume tangkapan terakhir (Kg)</p>
            </div>
          </div>

          <div className="h-80 w-full">
            <ResponsiveContainer width="100%" height="100%">
              <AreaChart data={chartData} margin={{ top: 10, right: 10, left: -20, bottom: 0 }}>
                <defs>
                  <linearGradient id="colorBerat" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="5%" stopColor="#14B8A6" stopOpacity={0.4}/>
                    <stop offset="95%" stopColor="#14B8A6" stopOpacity={0}/>
                  </linearGradient>
                </defs>
                <CartesianGrid strokeDasharray="3 3" stroke="#1F2937" vertical={false} />
                <XAxis dataKey="name" stroke="#64748B" fontSize={12} tickLine={false} axisLine={false} />
                <YAxis stroke="#64748B" fontSize={12} tickLine={false} axisLine={false} />
                <Tooltip 
                  contentStyle={{ backgroundColor: '#111827', borderColor: '#334155', borderRadius: '12px', color: '#fff' }}
                  labelStyle={{ fontWeight: 'bold', color: '#14B8A6' }}
                />
                <Area type="monotone" dataKey="berat" name="Volume (Kg)" stroke="#14B8A6" strokeWidth={3} fillOpacity={1} fill="url(#colorBerat)" />
              </AreaChart>
            </ResponsiveContainer>
          </div>
        </div>

        {/* Vessel Monitoring Card */}
        <div className="bg-[#111827] border border-[#1F2937] p-6 rounded-2xl shadow-lg shadow-black/20 flex flex-col">
          <div className="mb-4">
            <h3 className="text-lg font-bold text-slate-100">Monitoring Kapal</h3>
            <p className="text-xs text-slate-400 mt-0.5">Status zona & lokasi kapal terakhir</p>
          </div>

          <div className="flex-1 space-y-4 overflow-y-auto max-h-[300px] pr-1">
            {data?.latestMonitoring?.length > 0 ? (
              data.latestMonitoring.map((mon) => {
                const isSafe = mon.status_monitoring === 'Aman';
                const isWarning = mon.status_monitoring === 'Waspada';
                return (
                  <div key={mon.id} className="p-3 bg-[#0F172A] border border-[#1F2937] rounded-xl flex items-center justify-between gap-3 hover:border-slate-700 transition-colors">
                    <div className="overflow-hidden">
                      <h4 className="font-semibold text-sm text-slate-200 truncate">{mon.nama_kapal}</h4>
                      <p className="text-xs text-slate-500 truncate mt-0.5">{mon.lokasi}</p>
                    </div>

                    <div className="shrink-0 flex items-center gap-1">
                      {isSafe ? (
                        <span className="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-semibold text-[10px] flex items-center gap-1">
                          <ShieldCheck className="w-3 h-3" /> Safe
                        </span>
                      ) : isWarning ? (
                        <span className="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 font-semibold text-[10px] flex items-center gap-1">
                          <AlertTriangle className="w-3 h-3 text-amber-500" /> Caution
                        </span>
                      ) : (
                        <span className="px-2 py-0.5 rounded-full bg-rose-500/10 text-rose-400 font-semibold text-[10px] flex items-center gap-1">
                          <AlertTriangle className="w-3 h-3 text-rose-500 animate-flash" /> Alert
                        </span>
                      )}
                    </div>
                  </div>
                );
              })
            ) : (
              <div className="text-center py-8 text-slate-500 text-sm">
                Tidak ada data monitoring aktif.
              </div>
            )}
          </div>
        </div>
      </div>

      {/* Catches Summary Table Row */}
      <div className="bg-[#111827] border border-[#1F2937] rounded-2xl p-6 shadow-lg shadow-black/20">
        <div className="flex items-center justify-between mb-5">
          <div>
            <h3 className="text-lg font-bold text-slate-100">Daftar Tangkapan Terakhir</h3>
            <p className="text-xs text-slate-400 mt-0.5">Catatan pendaratan ikan pelabuhan kupang</p>
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-[#1F2937] text-slate-400 text-xs uppercase tracking-wider">
                <th className="py-3 px-4">Nama Kapal</th>
                <th className="py-3 px-4">Jenis Ikan</th>
                <th className="py-3 px-4">Berat (Kg)</th>
                <th className="py-3 px-4">Tanggal Pendaratan</th>
                <th className="py-3 px-4">Lokasi Tangkap</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-[#1F2937] text-sm">
              {rawCatch.length > 0 ? (
                rawCatch.map((item) => (
                  <tr key={item.id} className="hover:bg-[#151f30] text-slate-300 transition-colors">
                    <td className="py-3.5 px-4 font-semibold text-slate-200">{item.nama_kapal}</td>
                    <td className="py-3.5 px-4">{item.jenis_ikan}</td>
                    <td className="py-3.5 px-4 font-mono">{parseFloat(item.berat).toLocaleString('id-ID')} Kg</td>
                    <td className="py-3.5 px-4">{item.tanggal_tangkap}</td>
                    <td className="py-3.5 px-4 text-slate-400">{item.lokasi_tangkap || '-'}</td>
                  </tr>
                ))
              ) : (
                <tr>
                  <td colSpan="5" className="text-center py-8 text-slate-500">
                    Belum ada data tangkapan.
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
