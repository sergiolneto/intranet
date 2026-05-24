import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

const RelatoriosFinanceiro = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [pedidos, setPedidos] = useState([]);

  useEffect(() => {
    const fetchPedidos = async () => {
      try {
        const response = await fetch('http://localhost:8080/api/financeiro/pedidos');
        if (response.ok) {
          const data = await response.json();
          // Filter logic: if user perm > 2, only show their unit's requests
          if (user.idPerm > 2) {
            setPedidos(data.filter(p => p.unidadeId === user.idUnidade.toString()));
          } else {
            setPedidos(data);
          }
        }
      } catch (error) {
        console.error("Error fetching financial reports", error);
      }
    };
    fetchPedidos();
  }, [user]);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Relatórios Financeiros</h2></center></div>
      <br />
      <center>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Data</th>
              <th>Item / Categoria</th>
              <th>Quantidade</th>
              <th>Unidade</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            {pedidos.length > 0 ? pedidos.map(p => (
              <tr key={p.id}>
                <td>{p.id.substring(0, 8)}...</td>
                <td>{p.dataSolicitacao}</td>
                <td>{p.item}</td>
                <td>{p.quantidade}</td>
                <td>{p.unidadeId}</td>
                <td>{p.status}</td>
              </tr>
            )) : (
              <tr><td colSpan="6">Nenhum registro encontrado.</td></tr>
            )}
          </tbody>
        </table>
        <br />
        <button className="button" onClick={() => navigate('/home')}>Voltar</button>
      </center>
    </div>
  );
};

export default RelatoriosFinanceiro;
