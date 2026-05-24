import React from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

const Navbar = ({ onInativo }) => {
  const { user } = useAuth();
  const perm = user?.idPerm || 0;

  return (
    <div className="menu-container">
      <ul className="menu clearfix">
        <li><Link to="/home">Home</Link></li>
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
          </ul>
        </li>
        <li>
          <a href="#">secretaria</a>
          <ul className="sub-menu">
            <li><Link to="/rh/solicitacao?tipo=reu">Solicitação de reunião</Link></li>
            <li>
              <a href="#">Unidades</a>
              <ul className="sub-menu">
                <li><Link to="/rh/solicitacao?tipo=manu">Manutenção</Link></li>
                <li><Link to="/rh/solicitacao?tipo=req">Solicitação de mateiral</Link></li>
              </ul>
            </li>
          </ul>
        </li>
        <li>
          <a href="#">Convênios</a>
          <ul className="sub-menu">
            <li><Link to="/faq/convenios">FAQ</Link></li>
          </ul>
        </li>
        <li>
          <a href="#">service desk</a>
          <ul className="sub-menu">
            <li><Link to="/chamados/abrir">abertura de chamado</Link></li>
            <li><Link to="/chamados/status">status de chamado</Link></li>
            <li><a href="#">Relatórios</a></li>
            {(perm === 5 || perm === 0) && <li><Link to="/admin/usuarios">Gestão de Usuários</Link></li>}
          </ul>
        </li>
        {perm <= 2 ? (
          <li>
            <a href="#">diretoria</a>
            <ul className="sub-menu">
              <li><Link to="/diretoria/aprovacoes">Aprovações</Link></li>
              <li><Link to="/diretoria/relatorio">Relatorio Geral</Link></li>
            </ul>
          </li>
        ) : (
          <li><Link to="/rh/solicitacao?tipo=dir">diretoria</Link></li>
        )}
        <li>
          { (perm === 4 || perm === 2 || perm === 0) ? (
            <Link to='/rh/painel'>Talentos Humanos</Link>
          ) : (
            <a href="#">Talentos humanos</a>
          )}
          <ul className="sub-menu">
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
              <Link to="/rh/solicitacao?tipo=mov">substituição de pessoal</Link>
              <ul className="sub-menu">
                <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
              </ul>
            </li>
            <li>
              <Link to="/rh/solicitacao?tipo=emp">emprestimo de pessoal</Link>
              <ul className="sub-menu">
                <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
              </ul>
            </li>
            <li>
              <Link to="/rh/solicitacao?tipo=uni">uniformes</Link>
              <ul className="sub-menu">
                <li><Link to="/rh/solicitacao?tipo=uni">Solicitações</Link></li>
                <li><Link to="/rh/aprovacoes">Aprovações</Link></li>
              </ul>
            </li>
          </ul>
        </li>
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
