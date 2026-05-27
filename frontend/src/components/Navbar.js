import React from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import { useFlags } from '../context/FlagsContext';

const Navbar = ({ onInativo }) => {
  const { user } = useAuth();
  const { flags } = useFlags();
  const perm = user?.idPerm ?? 999;

  return (
    <div className="menu-container">
      <ul className="menu clearfix">
        <li><Link to="/home">Home</Link></li>
        {flags.gamificacao && <li><Link to="/admin/ranking" style={{ color: 'gold' }}>🏆 Ranking</Link></li>}

        {/* ===== FINANÇAS ===== */}
        {flags.financeiro && (
          <li>
            <a href="#">Finanças</a>
            <ul className="sub-menu">
              <li>
                <a href="#">Solicitações</a>
                <ul className="sub-menu">
                  <li><Link to="/financeiro/escritorio">Escritório</Link></li>
                  <li><Link to="/financeiro/limpeza">Limpeza</Link></li>
                  <li><Link to="/financeiro/grafica">Gráfica</Link></li>
                  <li><Link to="/financeiro/dental">Dental</Link></li>
                  <li><Link to="/financeiro/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
              <li>
                <a href="#">Reembolsos</a>
                <ul className="sub-menu">
                  <li><Link to="/financeiro/reembolso/solicitacao">Solicitação</Link></li>
                  <li><Link to="/financeiro/reembolso/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
              {perm <= 2 && <li><Link to="/financeiro/relatorio/geral">Relatorio Geral</Link></li>}
              <li><Link to="/financeiro/relatorio/aprovados">Relatorio Aprovados</Link></li>
              {/* Comissão de Vendas: visível para Financeiro (3) e Admin (0) */}
              {flags.vendas && [0, 3].includes(perm) && (
                <li><Link to="/vendas/comissao">Comissão de Vendas</Link></li>
              )}
            </ul>
          </li>
        )}

        {/* ===== SECRETARIA ===== */}
        {flags.secretaria && (
          <li>
            <a href="#">Secretaria</a>
            <ul className="sub-menu">
              <li><Link to="/rh/solicitacao?tipo=reu">Solicitação de reunião</Link></li>
              <li>
                <a href="#">Unidades</a>
                <ul className="sub-menu">
                  <li><Link to="/rh/solicitacao?tipo=manu">Manutenção</Link></li>
                  <li><Link to="/rh/solicitacao?tipo=req">Solicitação de material</Link></li>
                </ul>
              </li>
            </ul>
          </li>
        )}

        {/* ===== CONVÊNIOS ===== */}
        {flags.convenios && (
          <li>
            <a href="#">Convênios</a>
            <ul className="sub-menu">
              <li><Link to="/faq/convenios">FAQ</Link></li>
            </ul>
          </li>
        )}

        {/* ===== SERVICE DESK ===== */}
        {flags.servicedesk && (
          <li>
            <a href="#">Service Desk</a>
            <ul className="sub-menu">
              <li><Link to="/chamados/abrir">Abertura de chamado</Link></li>
              <li><Link to="/chamados/status">Status de chamado</Link></li>
              <li><a href="#">Relatórios</a></li>
              {(perm === 5 || perm === 0) && (
                <li><Link to="/admin/usuarios">Gestão de Usuários</Link></li>
              )}
            </ul>
          </li>
        )}

        {/* ===== DIRETORIA ===== */}
        {flags.diretoria && (
          perm <= 2 ? (
            <li>
              <a href="#">Diretoria</a>
              <ul className="sub-menu">
                <li><Link to="/diretoria/aprovacoes">Aprovações</Link></li>
                <li><Link to="/diretoria/relatorio">Relatorio Geral</Link></li>
              </ul>
            </li>
          ) : (
            <li><Link to="/rh/solicitacao?tipo=dir">Diretoria</Link></li>
          )
        )}

        {/* ===== TALENTOS HUMANOS ===== */}
        {flags.rh && (
          <li>
            {(perm === 4 || perm === 2 || perm === 0) ? (
              <Link to="/rh/painel">Talentos Humanos</Link>
            ) : (
              <a href="#">Talentos Humanos</a>
            )}
            <ul className="sub-menu">
              <li><Link to="/rh/ponto" style={{ color: 'green' }}>📍 Bater Ponto</Link></li>
              <li>
                <Link to="/rh/solicitacao?tipo=fer">Solicitação de férias</Link>
                <ul className="sub-menu">
                  <li><Link to="/rh/relatorios">Relatórios</Link></li>
                  <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
              <li>
                <Link to="/rh/solicitacao?tipo=cont">Contratação de pessoal</Link>
                <ul className="sub-menu">
                  <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
              <li>
                <Link to="/rh/solicitacao?tipo=mov">Substituição de pessoal</Link>
                <ul className="sub-menu">
                  <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
              <li>
                <Link to="/rh/solicitacao?tipo=emp">Empréstimo de pessoal</Link>
                <ul className="sub-menu">
                  <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
              <li>
                <Link to="/rh/solicitacao?tipo=uni">Uniformes</Link>
                <ul className="sub-menu">
                  <li><Link to="/rh/solicitacao?tipo=uni">Solicitações</Link></li>
                  <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
                </ul>
              </li>
            </ul>
          </li>
        )}

        {/* ===== VENDAS ===== */}
        {flags.vendas && [0, 2, 6].includes(perm) && (
          <li>
            <a href="#">Vendas</a>
            <ul className="sub-menu">
              {/* Apenas Vendedor pode registrar */}
              {perm === 6 && (
                <li><Link to="/vendas/cadastro">Nova Venda</Link></li>
              )}
              {/* Painel disponível para Vendedor, Admin e Diretoria */}
              <li><Link to="/vendas/painel">Painel de Vendas</Link></li>
            </ul>
          </li>
        )}

        {/* ===== RELATÓRIOS ===== */}
        <li>
          <a href="#">Gerencial</a>
          <ul className="sub-menu">
            {(perm <= 2 || perm === 4) && <li><Link to="/rh/relatorios/ponto">Relatório de Ponto</Link></li>}
            {flags.estoque && <li><Link to="/rh/relatorios/estoque">Relatório de Estoque</Link></li>}
            {(perm <= 2) && <li><Link to="/vendas/relatorio-geral">Relatório de Vendas</Link></li>}
            {perm <= 2 && <li><Link to="/diretoria/relatorio">Consolidado Geral</Link></li>}
          </ul>
        </li>

        {/* ===== APROVAÇÕES ===== */}
        <li>
          <a href="#">Aprovações</a>
          <ul className="sub-menu">
            <li><a href="#">Aprovações</a></li>
            <li><a href="#">Relatorio Geral</a></li>
          </ul>
        </li>
      </ul>
    </div>
  );
};

export default Navbar;
