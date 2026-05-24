import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

// Comissão padrão de 5% por venda
const TAXA_COMISSAO = 0.05;

const ComissaoVendas = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [vendas, setVendas] = useState([]);

  useEffect(() => {
    fetch('http://localhost:8080/api/vendas')
      .then(res => res.json())
      .then(data => setVendas(data))
      .catch(err => console.error('Erro ao buscar vendas para comissão', err));
  }, []);

  // Agrupar vendas por vendedor e calcular totais
  const resumoPorVendedor = vendas.reduce((acc, v) => {
    const totalVenda = (v.valor || 0) * (v.quantidade || 1);
    if (!acc[v.vendedor]) {
      acc[v.vendedor] = { vendedor: v.vendedor, totalVendas: 0, qtdVendas: 0, comissao: 0 };
    }
    acc[v.vendedor].totalVendas += totalVenda;
    acc[v.vendedor].qtdVendas += 1;
    acc[v.vendedor].comissao += totalVenda * TAXA_COMISSAO;
    return acc;
  }, {});

  const resumo = Object.values(resumoPorVendedor);
  const totalComissoes = resumo.reduce((acc, r) => acc + r.comissao, 0);
  const totalFaturamento = resumo.reduce((acc, r) => acc + r.totalVendas, 0);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header">
        <center><h2>Relatório de Comissões de Vendas</h2></center>
      </div>
      <br />
      <center>
        <p style={{ marginBottom: '15px', color: '#aaa' }}>
          Taxa de comissão aplicada: <strong>{(TAXA_COMISSAO * 100).toFixed(0)}%</strong>
        </p>
        <table>
          <thead>
            <tr>
              <th>Vendedor</th>
              <th>Qtd. Vendas</th>
              <th>Faturamento Total</th>
              <th>Comissão ({(TAXA_COMISSAO * 100).toFixed(0)}%)</th>
            </tr>
          </thead>
          <tbody>
            {resumo.length > 0 ? resumo.map((r, idx) => (
              <tr key={idx}>
                <td>{r.vendedor}</td>
                <td>{r.qtdVendas}</td>
                <td>R$ {r.totalVendas.toFixed(2)}</td>
                <td><strong>R$ {r.comissao.toFixed(2)}</strong></td>
              </tr>
            )) : (
              <tr><td colSpan="4">Nenhuma venda registrada no período.</td></tr>
            )}
          </tbody>
          {resumo.length > 0 && (
            <tfoot>
              <tr>
                <td colSpan="2"><strong>Total Geral</strong></td>
                <td><strong>R$ {totalFaturamento.toFixed(2)}</strong></td>
                <td><strong>R$ {totalComissoes.toFixed(2)}</strong></td>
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

export default ComissaoVendas;
