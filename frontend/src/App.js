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
import RegistroPonto from './pages/RH/RegistroPonto';
import RelatorioPonto from './pages/RH/RelatorioPonto';
import RelatorioEstoque from './pages/RH/RelatorioEstoque';
import ListaUsuarios from './pages/Admin/ListaUsuarios';
import CadastroUsuario from './pages/Admin/CadastroUsuario';
import Ranking from './pages/Admin/Ranking';
import CadastroVenda from './pages/Vendas/CadastroVenda';
import RelatorioVendasGeral from './pages/Vendas/RelatorioVendasGeral';
import PainelVendas from './pages/Vendas/PainelVendas';
import ComissaoVendas from './pages/Vendas/ComissaoVendas';
import { useAuth } from './context/AuthContext';
import { useFlags } from './context/FlagsContext';
import './App.css';

function App() {
  const { user } = useAuth();
  const { flags } = useFlags();

  return (
    <Router>
      <Routes>
        <Route path="/login" element={!user ? <Login /> : <Navigate to="/home" />} />

        {/* Home */}
        <Route path="/home" element={user ? <Home /> : <Navigate to="/login" replace />} />

        {/* Service Desk */}
        {flags.servicedesk && <>
          <Route path="/chamados/abrir" element={user ? <AbrirChamado /> : <Navigate to="/login" replace />} />
          <Route path="/chamados/status" element={user ? <ListaChamados /> : <Navigate to="/login" replace />} />
        </>}

        {/* Financeiro */}
        {flags.financeiro && <>
          <Route path="/financeiro/:categoria" element={user ? <SolicitacoesFinanceiro /> : <Navigate to="/login" replace />} />
          <Route path="/financeiro/relatorio/:tipo" element={user ? <RelatoriosFinanceiro /> : <Navigate to="/login" replace />} />
        </>}

        {/* RH */}
        {flags.rh && <>
          <Route path="/rh/solicitacao" element={user ? <SolicitacoesRH /> : <Navigate to="/login" replace />} />
          <Route path="/rh/painel" element={user ? <PainelTalentos /> : <Navigate to="/login" replace />} />
          <Route path="/rh/ponto" element={user ? <RegistroPonto /> : <Navigate to="/login" replace />} />
          <Route path="/rh/relatorios/ponto" element={user?.idPerm <= 2 || user?.idPerm === 4 ? <RelatorioPonto /> : <Navigate to="/home" />} />
          <Route path="/rh/relatorios/estoque" element={flags.estoque ? <RelatorioEstoque /> : <Navigate to="/home" />} />
        </>}

        {/* Vendas - Cadastro: apenas Vendedor (6) */}
        {flags.vendas && <>
          <Route
            path="/vendas/cadastro"
            element={user?.idPerm === 6 ? <CadastroVenda /> : <Navigate to="/home" />}
          />
          {/* Painel: Vendedor (6), Admin (0), Diretoria (2) */}
          <Route
            path="/vendas/painel"
            element={[0, 2, 6].includes(user?.idPerm) ? <PainelVendas /> : <Navigate to="/home" />}
          />
          <Route
            path="/vendas/relatorio-geral"
            element={[0, 2].includes(user?.idPerm) ? <RelatorioVendasGeral /> : <Navigate to="/home" />}
          />
          {/* Comissão: Financeiro (3), Admin (0) */}
          <Route
            path="/vendas/comissao"
            element={[0, 3].includes(user?.idPerm) ? <ComissaoVendas /> : <Navigate to="/home" />}
          />
        </>}

        {/* Admin */}
        <Route
          path="/admin/usuarios"
          element={user?.idPerm === 0 || user?.idPerm === 5 ? <ListaUsuarios /> : <Navigate to="/home" />}
        />
        <Route
          path="/admin/cadastro"
          element={user?.idPerm === 0 || user?.idPerm === 5 ? <CadastroUsuario /> : <Navigate to="/home" />}
        />
        <Route
          path="/admin/ranking"
          element={flags.gamificacao ? <Ranking /> : <Navigate to="/home" />}
        />

        <Route path="/" element={<Navigate to={user ? "/home" : "/login"} replace />} />
      </Routes>
    </Router>
  );
}

export default App;
