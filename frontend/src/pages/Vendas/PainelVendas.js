import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

// Perm 6 = Vendedor, Perm 0 = Admin, Perm 2 = Diretoria
const FULL_ACCESS = [0, 2];

const PainelVendas = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [vendas, setVendas] = useState([]);
  const isFullAccess = FULL_ACCESS.includes(user?.idPerm);

  useEffect(() => {
    const endpoint = isFullAccess
      ? 'http://localhost:8080/api/vendas'
      : `http://localhost:8080/api/vendas/vendedor/${user.userName}`;

    fetch(endpoint)
      .then(res => res.json())
      .then(data => setVendas(data))
      .catch(err => console.error('Erro ao buscar vendas', err));
  }, [user, isFullAccess]);

  const totalVendas = vendas.reduce((acc, v) => acc + (v.valor * v.quantidade || 0), 0);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header">
        <center>
          <h2>Painel de Vendas {!isFullAccess ? '(Minhas Vendas)' : ''}</h2>
        </center>
      </div>
      <br />
      <center>
        {user?.idPerm === 6 && (
          <button className="button" style={{ marginBottom: '15px' }} onClick={() => navigate('/vendas/cadastro')}>
            + Nova Venda
          </button>
        )}
        <table>
          <thead>
            <tr>
              {isFullAccess && <th>Vendedor</th>}
              <th>Data</th>
              <th>Cliente</th>
              <th>Produto</th>
              <th>Qtd</th>
              <th>Valor Unit.</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            {vendas.length > 0 ? vendas.map(v => (
              <tr key={v.id}>
                {isFullAccess && <td>{v.vendedor}</td>}
                <td>{v.dataVenda}</td>
                <td>{v.cliente}</td>
                <td>{v.produto}</td>
                <td>{v.quantidade}</td>
                <td>R$ {v.valor?.toFixed(2)}</td>
                <td>R$ {(v.valor * v.quantidade).toFixed(2)}</td>
                <td>{v.status}</td>
              </tr>
            )) : (
              <tr><td colSpan={isFullAccess ? 8 : 7}>Nenhuma venda encontrada.</td></tr>
            )}
          </tbody>
          {vendas.length > 0 && (
            <tfoot>
              <tr>
                <td colSpan={isFullAccess ? 6 : 5}><strong>Total Geral:</strong></td>
                <td colSpan="2"><strong>R$ {totalVendas.toFixed(2)}</strong></td>
              </tr>
            </tfoot>
          )}
        </table>
        <br />
        <button className="button" onClick={() => navigate('/home')}>Voltar</button>
      </center>
    </div>
  );
};

export default PainelVendas;
