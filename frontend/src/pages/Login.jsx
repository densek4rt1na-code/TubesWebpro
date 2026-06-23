import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { Anchor, Lock, User, AlertCircle } from 'lucide-react';

export default function Login({ onLoginSuccess }) {
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      const response = await fetch('/api/api.php?action=login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ username, password }),
      });

      const result = await response.json();

      if (result.success) {
        onLoginSuccess(result.data);
        navigate('/');
      } else {
        setError(result.message || 'Username atau password salah.');
      }
    } catch (err) {
      setError('Gagal menghubungi server. Pastikan XAMPP Anda aktif.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-[#0B1120] flex flex-col items-center justify-center p-6 relative overflow-hidden">
      {/* Decorative gradients */}
      <div className="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] rounded-full bg-teal-500/10 blur-[120px] pointer-events-none" />
      <div className="absolute bottom-[-20%] right-[-10%] w-[50%] h-[50%] rounded-full bg-blue-600/10 blur-[120px] pointer-events-none" />

      <div className="w-full max-w-md relative z-10">
        {/* Brand Header */}
        <div className="text-center mb-8">
          <div className="inline-flex items-center justify-center w-16 h-16 rounded-3xl bg-gradient-to-tr from-[#14B8A6] to-cyan-500 shadow-xl shadow-teal-500/20 mb-4 animate-bounce">
            <Anchor className="text-white w-8 h-8" />
          </div>
          <h1 className="text-3xl font-bold tracking-tight text-white">Smart Maritim</h1>
          <p className="text-slate-400 mt-2 text-sm">Pelabuhan & Perikanan Terpadu Kota Kupang</p>
        </div>

        {/* Card Form */}
        <div className="bg-[#111827]/80 backdrop-blur-xl border border-[#1F2937] rounded-3xl p-8 shadow-2xl">
          <h2 className="text-xl font-semibold text-slate-100 mb-6 text-center">Masuk ke Akun Anda</h2>

          {error && (
            <div className="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm flex items-start gap-3">
              <AlertCircle className="w-5 h-5 shrink-0 mt-0.5" />
              <span>{error}</span>
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-5">
            <div>
              <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Username / Email</label>
              <div className="relative">
                <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                  <User className="w-5 h-5" />
                </div>
                <input
                  type="text"
                  required
                  placeholder="Masukkan username atau email"
                  value={username}
                  onChange={(e) => setUsername(e.target.value)}
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-3 pl-11 pr-4 text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/13 transition-all"
                />
              </div>
            </div>

            <div>
              <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Password</label>
              <div className="relative">
                <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                  <Lock className="w-5 h-5" />
                </div>
                <input
                  type="password"
                  required
                  placeholder="Masukkan password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  className="w-full bg-[#0F172A] border border-[#334155] rounded-xl py-3 pl-11 pr-4 text-slate-100 placeholder-slate-500 focus:outline-none focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/13 transition-all"
                />
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="w-full bg-gradient-to-r from-[#14B8A6] to-teal-500 hover:from-[#0D9488] hover:to-teal-600 disabled:from-teal-800 disabled:to-teal-900 text-white font-semibold py-3 px-4 rounded-xl transition-all shadow-lg shadow-teal-500/20 active:translate-y-0.5"
            >
              {loading ? 'Memproses...' : 'Masuk Aplikasi'}
            </button>
          </form>

          {/* Registration Link */}
          <div className="mt-8 text-center border-t border-[#1F2937] pt-6">
            <p className="text-slate-400 text-sm">
              Belum punya akun?{' '}
              <Link to="/register" className="text-[#14B8A6] hover:text-[#2DD4BF] font-medium transition-colors">
                Daftar sekarang
              </Link>
            </p>
          </div>
        </div>

        {/* Footer */}
        <p className="text-center text-xs text-slate-500 mt-8">
          &copy; {new Date().getFullYear()} Smart Maritim Kupang. All rights reserved.
        </p>
      </div>
    </div>
  );
}
