import React, { useState, useEffect } from 'react';
import { Link } from 'react-router-dom';
import Swal from 'sweetalert2';
import Navbar from '../components/Navbar';
import { useAuth } from '../context/AuthContext';
import useInactivityTimeout from '../hooks/useInactivityTimeout';

const CalendarWidget = () => {
  const date = new Date();
  const day = date.getDate();
  const year = date.getFullYear();
  const monthName = date.toLocaleString('pt-BR', { month: 'long' });
  const dayNames = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
  
  const firstDayOfMonth = new Date(year, date.getMonth(), 1);
  const startDayOfWeek = firstDayOfMonth.getDay();
  const daysInMonth = new Date(year, date.getMonth() + 1, 0).getDate();
  
  const cells = [];
  for (let i = 0; i < startDayOfWeek; i++) {
    cells.push(<div key={`empty-${i}`} className="calendar-day-num empty"></div>);
  }
  for (let d = 1; d <= daysInMonth; d++) {
    const isToday = d === day;
    cells.push(
      <div key={`day-${d}`} className={`calendar-day-num ${isToday ? 'today' : ''}`}>
        {d}
      </div>
    );
  }
  
  return (
    <div className="calendar-card">
      <div className="calendar-header">
        {monthName} {year}
      </div>
      <div className="calendar-body">
        <div className="calendar-grid" style={{ marginBottom: '8px' }}>
          {dayNames.map(name => (
            <div key={name} className="calendar-day-name">{name}</div>
          ))}
        </div>
        <div className="calendar-grid">
          {cells}
        </div>
      </div>
    </div>
  );
};

const Home = () => {
  const { user, logout } = useAuth();
  const [greeting, setGreeting] = useState('');
  const [stats, setStats] = useState({
    serviceDeskActive: 0,
    rhPending: 0,
    financeiroPending: 0,
    vendasCount: 0,
    vendasTotalValor: 0.0,
  });
  const [loadingStats, setLoadingStats] = useState(true);

  const handleInativo = () => {
    Swal.fire({
      title: "Insira sua senha:",
      input: 'password',
      inputPlaceholder: 'digite sua senha',
      icon: 'warning',
      inputAttributes: {
        autocapitalize: 'off'
      },
      allowOutsideClick: false,
      allowEscapeKey: false,
      showCancelButton: true,
      confirmButtonText: 'OK',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed && result.value) {
        Swal.fire('Liberado', 'Continue as atividades', 'success');
      } else if (result.isDismissed || !result.value) {
        logout();
      }
    });
  };

  useInactivityTimeout(handleInativo, 30 * 60 * 1000); // 30 minutes

  useEffect(() => {
    const hours = new Date().getHours();
    if (hours < 12) setGreeting('Bom Dia');
    else if (hours < 18) setGreeting('Boa Tarde');
    else setGreeting('Boa Noite');

    // Fetch Stats
    fetch('http://localhost:8080/api/dashboard/stats')
      .then(res => res.json())
      .then(data => {
        setStats(data);
        setLoadingStats(false);
      })
      .catch(err => {
        console.error("Error fetching stats:", err);
        setLoadingStats(false);
      });
  }, []);

  const getDayDetails = () => {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return new Date().toLocaleDateString('pt-BR', options);
  };

  const renderRoleWidget = () => {
    const perm = user?.idPerm ?? 999;
    switch (perm) {
      case 0:
      case 5:
        return (
          <div className="premium-card primary">
            <h3 className="role-widget-title">⚙️ Painel do Administrador & Gestão</h3>
            <p className="announcement-desc">Gerencie os acessos, permissões e usuários da Intranet.</p>
            <div className="role-shortcut-grid">
              <Link to="/admin/usuarios" className="shortcut-btn">👥 Gestão de Usuários</Link>
              <Link to="/admin/cadastro" className="shortcut-btn">➕ Cadastrar Usuário</Link>
            </div>
          </div>
        );
      case 2:
        return (
          <div className="premium-card primary">
            <h3 className="role-widget-title">📈 Diretoria - Indicadores Estratégicos</h3>
            <div className="kpi-row">
              <div className="kpi-box">
                <div className="kpi-num">{stats.vendasCount}</div>
                <div className="kpi-label">Vendas Realizadas</div>
              </div>
              <div className="kpi-box">
                <div className="kpi-num">R$ {stats.vendasTotalValor.toFixed(2)}</div>
                <div className="kpi-label">Faturamento Total</div>
              </div>
              <div className="kpi-box">
                <div className="kpi-num">{stats.serviceDeskActive}</div>
                <div className="kpi-label">Chamados TI Abertos</div>
              </div>
            </div>
            <div className="role-shortcut-grid">
              <Link to="/vendas/painel" className="shortcut-btn">📊 Acessar Painel de Vendas</Link>
              <Link to="/financeiro/relatorio/geral" className="shortcut-btn">📄 Relatório Geral</Link>
            </div>
          </div>
        );
      case 3:
        return (
          <div className="premium-card success">
            <h3 className="role-widget-title">💰 Finanças & Comissões de Venda</h3>
            <p className="announcement-desc">Monitore as solicitações pendentes e comissões do time de vendas.</p>
            <div className="kpi-row">
              <div className="kpi-box">
                <div className="kpi-num">{stats.financeiroPending}</div>
                <div className="kpi-label">Aprovações Pendentes</div>
              </div>
              <div className="kpi-box">
                <div className="kpi-num">R$ {stats.vendasTotalValor.toFixed(2)}</div>
                <div className="kpi-label">Faturamento Geral</div>
              </div>
            </div>
            <div className="role-shortcut-grid">
              <Link to="/vendas/comissao" className="shortcut-btn">🧾 Comissão de Vendas</Link>
              <Link to="/financeiro/reembolso/aprovacoes" className="shortcut-btn">💸 Aprovador de Reembolso</Link>
            </div>
          </div>
        );
      case 4:
        return (
          <div className="premium-card info">
            <h3 className="role-widget-title">👥 Gestão de Pessoas - Talentos Humanos</h3>
            <p className="announcement-desc">Veja as requisições de contratação, uniformes e solicitações de férias pendentes.</p>
            <div className="kpi-row">
              <div className="kpi-box">
                <div className="kpi-num">{stats.rhPending}</div>
                <div className="kpi-label">Requisições Pendentes</div>
              </div>
            </div>
            <div className="role-shortcut-grid">
              <Link to="/rh/painel" className="shortcut-btn">🏢 Painel de Talentos</Link>
              <Link to="/rh/solicitacao?tipo=fer" className="shortcut-btn">📅 Férias & Uniformes</Link>
            </div>
          </div>
        );
      case 6:
        return (
          <div className="premium-card warning">
            <h3 className="role-widget-title">🛍️ Painel de Vendas & Comissões</h3>
            <div className="kpi-row">
              <div className="kpi-box">
                <div className="kpi-num">{stats.vendasCount}</div>
                <div className="kpi-label">Minhas Vendas</div>
              </div>
              <div className="kpi-box">
                <div className="kpi-num">R$ {(stats.vendasTotalValor).toFixed(2)}</div>
                <div className="kpi-label">Volume de Vendas</div>
              </div>
            </div>
            <div className="role-shortcut-grid">
              <Link to="/vendas/cadastro" className="shortcut-btn">✍️ Registrar Nova Venda</Link>
              <Link to="/vendas/painel" className="shortcut-btn">📊 Acompanhar Minhas Vendas</Link>
            </div>
          </div>
        );
      default:
        return (
          <div className="premium-card">
            <h3 className="role-widget-title">💻 Minha Área de Trabalho</h3>
            <p className="announcement-desc">Consulte o andamento de seus chamados abertos no Service Desk ou abra novas solicitações.</p>
            <div className="role-shortcut-grid">
              <Link to="/chamados/abrir" className="shortcut-btn">🛠️ Abrir Novo Chamado</Link>
              <Link to="/chamados/status" className="shortcut-btn">📋 Status dos Chamados</Link>
            </div>
          </div>
        );
    }
  };

  return (
    <div className="dashboard-container">
      <Navbar onInativo={handleInativo} />
      
      <div className="dashboard-grid">
        {/* Coluna da Esquerda (Feed & Widgets de Área) */}
        <div>
          {/* Greeting Banner */}
          <div className="greeting-banner">
            <h1>{greeting}, {user?.realName || 'Colaborador'}!</h1>
            <p>Hoje é {getDayDetails()}</p>
          </div>

          {/* Área Específica do Usuário */}
          {renderRoleWidget()}

          {/* Notícias / Avisos Coletivos */}
          <div className="premium-card primary">
            <h3 className="role-widget-title">📢 Comunicados da Empresa</h3>
            <div className="announcement-section">
              <div className="announcement-item">
                <div className="announcement-meta">
                  <span className="announcement-badge">Geral</span>
                  <span>Publicado em: 25/05/2026</span>
                </div>
                <h4 className="announcement-title">Nova Política de Home Office 2026</h4>
                <p className="announcement-desc">
                  A diretoria definiu as diretrizes para o modelo híbrido. A partir do próximo mês, cada área estruturará suas escalas. Certifique-se de alinhar com sua gerência imediata.
                </p>
              </div>

              <div className="announcement-item">
                <div className="announcement-meta">
                  <span className="announcement-badge">Tecnologia</span>
                  <span>Publicado em: 24/05/2026</span>
                </div>
                <h4 className="announcement-title">Manutenção nos Servidores Internos</h4>
                <p className="announcement-desc">
                  O Service Desk informa que no próximo sábado (30/05), das 22h às 02h, haverá manutenção programada nos servidores da Intranet. O acesso poderá estar intermitente.
                </p>
              </div>

              <div className="announcement-item">
                <div className="announcement-meta">
                  <span className="announcement-badge">Eventos</span>
                  <span>Publicado em: 20/05/2026</span>
                </div>
                <h4 className="announcement-title">Palestra: IA e Produtividade Corporativa</h4>
                <p className="announcement-desc">
                  Não perca nossa próxima palestra interna sobre como aplicar Inteligência Artificial no dia a dia para otimizar fluxos de trabalho. Inscrições abertas no portal do RH.
                </p>
              </div>
            </div>
          </div>
        </div>

        {/* Coluna da Direita (Métricas Rápidas & Calendário) */}
        <div className="metrics-sidebar">
          {/* Calendário Integrado */}
          <CalendarWidget />

          {/* Painel de Resumos */}
          <div className="premium-card">
            <h3 className="role-widget-title" style={{ fontSize: '1.1rem', marginBottom: '12px' }}>📊 Resumo das Áreas</h3>
            <p className="announcement-desc" style={{ marginBottom: '16px', fontSize: '0.85rem' }}>Acompanhe o volume de solicitações ativas na empresa.</p>
            
            <div style={{ display: 'flex', flexDirection: 'column', gap: '12px' }}>
              <Link to="/chamados/status" className="metric-widget service-desk">
                <div className="metric-info">
                  <span className="metric-label">Service Desk</span>
                  <span className="metric-desc">Incidentes ativos</span>
                </div>
                <span className="metric-value">{loadingStats ? '...' : stats.serviceDeskActive}</span>
              </Link>

              <Link to="/rh/painel" className="metric-widget rh">
                <div className="metric-info">
                  <span className="metric-label">Recursos Humanos</span>
                  <span className="metric-desc">Pedidos pendentes</span>
                </div>
                <span className="metric-value">{loadingStats ? '...' : stats.rhPending}</span>
              </Link>

              <Link to="/financeiro/aprovacoes" className="metric-widget financeiro">
                <div className="metric-info">
                  <span className="metric-label">Financeiro</span>
                  <span className="metric-desc">Aprovações de compras</span>
                </div>
                <span className="metric-value">{loadingStats ? '...' : stats.financeiroPending}</span>
              </Link>

              <Link to="/vendas/painel" className="metric-widget vendas">
                <div className="metric-info">
                  <span className="metric-label">Vendas</span>
                  <span className="metric-desc">Total de negócios</span>
                </div>
                <span className="metric-value">{loadingStats ? '...' : stats.vendasCount}</span>
              </Link>
            </div>
          </div>
        </div>
      </div>

      <footer className="pe" style={{ padding: '10px 24px', zIndex: 2 }}>
        <button 
          className="button" 
          style={{ background: 'none', border: 'none', cursor: 'pointer', color: 'black', textDecoration: 'underline', padding: 0 }}
          onClick={async () => {
            await logout();
          }}
        >
          Sair da Conta (Logout)
        </button>
      </footer>
    </div>
  );
};

export default Home;
