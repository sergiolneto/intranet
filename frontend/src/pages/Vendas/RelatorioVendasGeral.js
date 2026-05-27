import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Navbar from '../../components/Navbar';

const RelatorioVendasGeral = () => {
  const navigate = useNavigate();
  const [vendas, setVendas] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchVendas = async () => {
      try {
        const response = await fetch('http://localhost:8080/api/vendas');
        if (response.ok) {
          const data = await response.json();
          setVendas(data);
        }
      } catch (error) {
        console.error("Erro ao carregar vendas", error);
      } finally {
        setLoading(false);
      }
    };
    fetchVendas();
  }, []);

  const totalFaturamento = vendas.reduce((acc, v) => acc + (v.valor * v.quantidade || 0), 0);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Relatório Consolidado de Vendas</h2></center></div>
      <br />
      <center>
        <div style={{ width: '80%' }}>
            <div style={{ background: '#f1f5f9', padding: '20px', borderRadius: '8px', marginBottom: '20px', textAlign: 'left' }}>
                <h3 style={{ margin: 0 }}>Faturamento Total: <span style={{ color: 'var(--success)' }}>R$ {totalFaturamento.toFixed(2)}</span></h3>
            </div>
            <table>
            <thead>
                <tr>
                <th>Data</th>
                <th>Vendedor</th>
                <th>Cliente</th>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Total</th>
                </tr>
            </thead>
            <tbody>
                {vendas.length > 0 ? vendas.map(v => (
                <tr key={v.id}>
                    <td>{v.dataVenda}</td>
                    <td>{v.vendedor}</td>
                    <td>{v.cliente}</td>
                    <td>{v.produto}</td>
                    <td>{v.quantidade}</td>
                    <td>R$ {(v.valor * v.quantidade).toFixed(2)}</td>
                </tr>
                )) : (
                <tr><td colSpan="6">{loading ? 'Carregando...' : 'Nenhuma venda registrada.'}</td></tr>
                )}
            </tbody>
            </table>
            <br />
            <button className="button" onClick={() => navigate('/home')}>Voltar</button>
        </div>
      </center>
    </div>
  );
};

export default RelatorioVendasGeral;
