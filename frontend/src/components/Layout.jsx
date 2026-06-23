import React, { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { 
  LayoutDashboard, 
  Ship, 
  Fish, 
  Compass, 
  DollarSign, 
  LogOut, 
  User, 
  Menu, 
  X,
  Anchor
} from 'lucide-react';

export default function Layout({ children, user, onLogout }) {
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const location = useLocation();
  const navigate = useNavigate();

  const menuItems = [
    { name: 'Dashboard', path: '/', icon: LayoutDashboard },
    { name: 'Data Kapal', path: '/kapal', icon: Ship },
    { name: 'Hasil Tangkapan', path: '/tangkapan', icon: Fish },
    { name: 'Parkir Kapal', path: '/parking', icon: Compass },
    { name: 'Harga Pasar Ikan', path: '/fish-price', icon: DollarSign },
  ];

  const handleLogout = async () => {
    if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
      await onLogout();
      navigate('/login');
    }
  };

  return (
    <div className="min-height-100vh flex bg-[#0B1120] text-slate-100 font-sans">
      {/* Sidebar for Desktop */}
      <aside className={`fixed inset-y-0 left-0 z-40 w-64 bg-[#111827] border-r border-[#1F2937] flex flex-col transform transition-transform duration-300 md:translate-x-0 ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'}`}>
        {/* Brand Logo */}
        <div className="h-16 flex items-center px-6 border-b border-[#1F2937] gap-3 bg-[#0F172A]">
          <Anchor className="text-[#14B8A6] w-7 h-7 animate-pulse" />
          <span className="font-bold text-lg tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-[#14B8A6] to-[#2DD4BF]">
            SMART MARITIM
          </span>
        </div>

        {/* User Info (Desktop) */}
        <div className="px-6 py-5 border-b border-[#1F2937] bg-[#111827]/50 flex items-center gap-3">
          <div className="w-10 h-10 rounded-full bg-gradient-to-tr from-[#14B8A6] to-[#0D9488] flex items-center justify-center font-bold text-white shadow-lg shadow-teal-500/20">
            {user?.nama ? user.nama.charAt(0).toUpperCase() : 'U'}
          </div>
          <div className="overflow-hidden">
            <h4 className="font-semibold text-sm truncate text-slate-200">{user?.nama || 'Pengguna'}</h4>
            <p className="text-xs text-[#14B8A6] capitalize font-medium">{user?.role || 'Guest'}</p>
          </div>
        </div>

        {/* Menu Navigation */}
        <nav className="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
          {menuItems.map((item) => {
            const Icon = item.icon;
            const isActive = location.pathname === item.path;
            return (
              <Link
                key={item.name}
                to={item.path}
                className={`flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group ${
                  isActive 
                    ? 'bg-gradient-to-r from-[#14B8A6]/20 to-teal-500/5 text-[#2DD4BF] border-l-4 border-[#14B8A6] pl-3' 
                    : 'text-slate-400 hover:bg-[#1F2937] hover:text-slate-200'
                }`}
                onClick={() => setSidebarOpen(false)}
              >
                <Icon className={`w-5 h-5 transition-transform duration-200 group-hover:scale-110 ${isActive ? 'text-[#14B8A6]' : 'text-slate-400'}`} />
                <span className="text-sm font-medium">{item.name}</span>
              </Link>
            );
          })}
        </nav>

        {/* Footer / Logout */}
        <div className="p-4 border-t border-[#1F2937] bg-[#0F172A]/50">
          <button 
            onClick={handleLogout}
            className="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 rounded-xl transition-all duration-200 border border-rose-500/20 font-medium text-sm"
          >
            <LogOut className="w-4 h-4" />
            Keluar Aplikasi
          </button>
        </div>
      </aside>

      {/* Main Content Area */}
      <div className="flex-1 md:pl-64 flex flex-col min-h-screen">
        {/* Header Navbar */}
        <header className="h-16 bg-[#111827]/80 backdrop-blur-md border-b border-[#1F2937] flex items-center justify-between px-6 sticky top-0 z-30">
          <div className="flex items-center gap-3">
            <button 
              onClick={() => setSidebarOpen(!sidebarOpen)}
              className="p-1.5 rounded-lg bg-[#1F2937] hover:bg-[#374151] text-slate-300 md:hidden transition-colors"
            >
              {sidebarOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
            </button>
            <div className="hidden md:block">
              <span className="text-xs font-semibold uppercase tracking-wider text-slate-500">Sistem Informasi Kupang</span>
              <h2 className="text-sm font-medium text-slate-400">Pusat Layanan Maritim & Pelabuhan</h2>
            </div>
          </div>

          <div className="flex items-center gap-3">
            <div className="text-right hidden sm:block">
              <p className="text-xs text-slate-400">Selamat datang,</p>
              <p className="text-sm font-semibold text-slate-200">{user?.nama}</p>
            </div>
            <div className="w-9 h-9 rounded-full bg-[#1F2937] border border-[#374151] flex items-center justify-center text-[#14B8A6] font-bold">
              <User className="w-4 h-4" />
            </div>
          </div>
        </header>

        {/* Page Children Container */}
        <main className="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">
          {children}
        </main>
      </div>

      {/* Mobile Sidebar Overlay */}
      {sidebarOpen && (
        <div 
          className="fixed inset-0 z-30 bg-black/60 backdrop-blur-sm md:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}
    </div>
  );
}
