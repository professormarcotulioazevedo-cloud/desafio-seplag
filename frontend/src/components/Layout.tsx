import { BarChart3, ClipboardList, FileText, LayoutDashboard, LogOut } from 'lucide-react';
import { NavLink, Outlet, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';

export function Layout() {
  const { logout, username } = useAuth();
  const navigate = useNavigate();

  const doLogout = () => {
    logout();
    navigate('/login');
  };

  return (
    <div className="app-shell">
      <aside className="sidebar">
        <div className="brand">
          <strong>SUBORC</strong>
          <span>Execucao orcamentaria</span>
        </div>
        <nav>
          <NavLink to="/"><LayoutDashboard size={18} /> Dashboard</NavLink>
          <NavLink to="/orcamentos"><FileText size={18} /> Orcamentos</NavLink>
          <NavLink to="/contratos"><ClipboardList size={18} /> Contratos</NavLink>
          <NavLink to="/graficos"><BarChart3 size={18} /> Analitico</NavLink>
        </nav>
        <button className="logout" onClick={doLogout}><LogOut size={18} /> Sair</button>
      </aside>
      <main className="main">
        <header className="topbar">
          <div>
            <strong>Sistema de Acompanhamento da Execucao Orcamentaria</strong>
            <span>{username}</span>
          </div>
        </header>
        <Outlet />
      </main>
    </div>
  );
}
