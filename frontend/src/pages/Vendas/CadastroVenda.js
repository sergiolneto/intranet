import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';
import Navbar from '../../components/Navbar';
import { useAuth } from '../../context/AuthContext';

const CadastroVenda = () => {
  const navigate = useNavigate();
  const { user } = useAuth();
  const [formData, setFormData] = useState({
    cliente: '',
    produto: '',
    valor: '',
    quantidade: '',
    dataVenda: new Date().toISOString().slice(0, 10),
  });

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const payload = {
        ...formData,
        vendedor: user.userName,
        valor: parseFloat(formData.valor),
        quantidade: parseInt(formData.quantidade),
      };

      const response = await fetch('http://localhost:8080/api/vendas', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });

      if (response.ok) {
        Swal.fire('Sucesso!', 'Venda registrada com sucesso!', 'success')
          .then(() => navigate('/vendas/painel'));
      } else {
        const msg = await response.text();
        Swal.fire('Erro', msg || 'Falha ao registrar venda.', 'error');
      }
    } catch (error) {
      Swal.fire('Erro', 'Erro de conexão com o servidor.', 'error');
    }
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Registrar Nova Venda</h2></center></div>
      <br />
      <center>
        <form onSubmit={handleSubmit} style={{ width: '40%' }}>
          <input
            className="select"
            style={{ width: '100%', marginBottom: '10px', color: 'white' }}
            name="cliente"
            placeholder="Nome do Cliente"
            onChange={handleChange}
            required
          />
          <input
            className="select"
            style={{ width: '100%', marginBottom: '10px', color: 'white' }}
            name="produto"
            placeholder="Produto / Serviço"
            onChange={handleChange}
            required
          />
          <input
            className="select"
            style={{ width: '100%', marginBottom: '10px', color: 'white' }}
            name="quantidade"
            type="number"
            min="1"
            placeholder="Quantidade"
            onChange={handleChange}
            required
          />
          <input
            className="select"
            style={{ width: '100%', marginBottom: '10px', color: 'white' }}
            name="valor"
            type="number"
            step="0.01"
            min="0"
            placeholder="Valor Unitário (R$)"
            onChange={handleChange}
            required
          />
          <input
            className="select"
            style={{ width: '100%', marginBottom: '20px', color: 'white' }}
            name="dataVenda"
            type="date"
            value={formData.dataVenda}
            onChange={handleChange}
            required
          />
          <div style={{ display: 'flex', gap: '10px', justifyContent: 'center' }}>
            <button type="submit" className="button">Registrar Venda</button>
            <button type="button" className="button" onClick={() => navigate('/vendas/painel')}>Cancelar</button>
          </div>
        </form>
      </center>
    </div>
  );
};

export default CadastroVenda;
