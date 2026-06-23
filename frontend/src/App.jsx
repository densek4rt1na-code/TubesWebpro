import React, { useState, useEffect } from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate, useNavigate } from 'react-router-dom';
import Layout from './components/Layout';
import Dashboard from './pages/Dashboard';
import Kapal from './pages/Kapal';
import Tangkapan from './pages/Tangkapan';
import Parking from './pages/Parking';
import FishPrice from './pages/FishPrice';
import Login from './pages/Login';
import Register from './pages/Register';

// Wrapper untuk Halaman Terproteksi
function ProtectedRoute({ user, loading, children }) {
  if (loading) {
    return (
      <div className="flex flex-col items-center justify-center min-h-screen bg-[#0B1120] text-slate-400 gap-4">
        <div className="w-10 h-10 border-4 border-[#14B8A6] border-t-transparent rounded-full animate-spin"></div>
        <p className="text-sm">Mengecek otentikasi...</p>
      </div>
    );
  }
  
  if (!user) {
    return <Navigate to="/login" replace />;
  }

  return children;
}

export default function App() {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    checkAuthStatus();
  }, []);

  const checkAuthStatus = async () => {
    try {
      const response = await fetch('/api/api.php?action=auth-status');
      const result = await response.json();
      if (result.success && result.data.loggedIn) {
        setUser(result.data.user);
      } else {
        setUser(null);
      }
    } catch (err) {
      console.error('Koneksi ke API gagal:', err);
      setUser(null);
    } finally {
      setLoading(false);
    }
  };

  const handleLoginSuccess = (userData) => {
    setUser(userData);
  };

  const handleLogout = async () => {
    try {
      await fetch('/api/api.php?action=logout', { method: 'POST' });
    } catch (err) {
      console.error('Logout error:', err);
    } finally {
      setUser(null);
    }
  };

  return (
    <Router>
      <Routes>
        {/* Public Routes */}
        <Route 
          path="/login" 
          element={
            user ? <Navigate to="/" replace /> : <Login onLoginSuccess={handleLoginSuccess} />
          } 
        />
        <Route 
          path="/register" 
          element={
            user ? <Navigate to="/" replace /> : <Register />
          } 
        />

        {/* Protected Application Routes */}
        <Route
          path="/*"
          element={
            <ProtectedRoute user={user} loading={loading}>
              <Layout user={user} onLogout={handleLogout}>
                <Routes>
                  <Route path="/" element={<Dashboard />} />
                  <Route path="/kapal" element={<Kapal user={user} />} />
                  <Route path="/tangkapan" element={<Tangkapan user={user} />} />
                  <Route path="/parking" element={<Parking user={user} />} />
                  <Route path="/fish-price" element={<FishPrice user={user} />} />
                  {/* Fallback redirect */}
                  <Route path="*" element={<Navigate to="/" replace />} />
                </Routes>
              </Layout>
            </ProtectedRoute>
          }
        />
      </Routes>
    </Router>
  );
}
