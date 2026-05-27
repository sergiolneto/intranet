import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Navbar from '../../components/Navbar';
import Swal from 'sweetalert2';

const RelatorioEstoque = () => {
  const navigate = useNavigate();
  const [produtos, setProdutos] = useState([]);
  const [loading, setLoading] = useState(true);

  const fetchEstoque = async () => {
    try {
      const response = await fetch('http://localhost:8080/api/estoque');
      if (response.ok) {
        const data = await response.json();
        setProdutos(data);
      }
    } catch (error) {
      console.error("Erro ao carregar estoque", error);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchEstoque();
  }, []);

  const handleUpdateQty = (id, current) => {
    Swal.fire({
      title: 'Atualizar Quantidade',
      input: 'number',
      inputValue: current,
      showCancelButton: true,
      confirmButtonText: 'Salvar'
    }).then(async (result) => {
      if (result.isConfirmed) {
        await fetch(`http://localhost:8080/api/estoque/${id}/quantidade`, {
          method: 'PATCH',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ quantidade: parseInt(result.value) })
        });
        fetchEstoque();
      }
    });
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Relatório de Estoque</h2></center></div>
      <br />
      <center>
        <div style={{ width: '80%' }}>
            <table>
            <thead>
                <tr>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Preço Unit.</th>
                <th>Quantidade</th>
                <th>Status</th>
                <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                {produtos.length > 0 ? produtos.map(p => (
                <tr key={p.id}>
                    <td>{p.nome}</td>
                    <td>{p.descricao}</td>
                    <td>R$ {p.preco?.toFixed(2)}</td>
                    <td style={{ fontWeight: 'bold' }}>{p.quantidade}</td>
                    <td>
                        {p.quantidade <= 5 ? (
                            <span style={{ color: 'red', fontWeight: 'bold' }}>⚠️ BAIXO ESTOQUE</span>
                        ) : (
                            <span style={{ color: 'green' }}>✓ OK</span>
                        )}
                    </td>
                    <td>
                        <button className="button" style={{ padding: '5px 10px', fontSize: '0.8rem' }} onClick={() => handleUpdateQty(p.id, p.quantidade)}>Ajustar</button>
                    </td>
                </tr>
                )) : (
                <tr><td colSpan="6">{loading ? 'Carregando...' : 'Nenhum item no estoque.'}</td></tr>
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

export default RelatorioEstoque;
