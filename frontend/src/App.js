import React from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';
import Home from './pages/Home';
import Login from './pages/Login';
import AbrirChamado from './pages/Chamados/AbrirChamado';
import ListaChamados from './pages/Chamados/ListaChamados';
import SolicitacoesFinanceiro from './pages/Financeiro/SolicitacoesFinanceiro';
import RelatoriosFinanceiro from './pages/Financeiro/RelatoriosFinanceiro';
import SolicitacoesRH from './pages/RH/SolicitacoesRH';
import PainelTalentos from './pages/RH/PainelTalentos';
import ListaUsuarios from './pages/Admin/ListaUsuarios';
import CadastroUsuario from './pages/Admin/CadastroUsuario';
import { useAuth } from './context/AuthContext';
import './App.css';

function App() {
  const { user } = useAuth();

  return (
    <Router>
      <Routes>
        <Route path="/login" element={!user ? <Login /> : <Navigate to="/home" />} />
        
        {/* Protected Routes */}
        <Route 
          path="/home" 
          element={user ? <Home /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/chamados/abrir" 
          element={user ? <AbrirChamado /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/chamados/status" 
          element={user ? <ListaChamados /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/financeiro/:categoria" 
          element={user ? <SolicitacoesFinanceiro /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/financeiro/relatorio/:tipo" 
          element={user ? <RelatoriosFinanceiro /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/rh/solicitacao" 
          element={user ? <SolicitacoesRH /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/rh/painel" 
          element={user ? <PainelTalentos /> : <Navigate to="/login" replace />} 
        />
        <Route 
          path="/admin/usuarios" 
          element={user?.idPerm === 0 || user?.idPerm === 5 ? <ListaUsuarios /> : <Navigate to="/home" />} 
        />
        <Route 
          path="/admin/cadastro" 
          element={user?.idPerm === 0 || user?.idPerm === 5 ? <CadastroUsuario /> : <Navigate to="/home" />} 
        />
        
        <Route path="/" element={<Navigate to={user ? "/home" : "/login"} replace />} />
      </Routes>
    </Router>
  );
}

export default App;
