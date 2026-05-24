import React, { useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import Swal from 'sweetalert2';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

const SolicitacoesFinanceiro = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const { categoria } = useParams(); // esc, lim, gra, dental
  
  const [item, setItem] = useState('');
  const [quantidade, setQuantidade] = useState(1);

  const categoriaMap = {
    'escritorio': 'Escritório',
    'limpeza': 'Limpeza',
    'grafica': 'Gráfica',
    'dental': 'Dental'
  };

  const labelCategoria = categoriaMap[categoria] || 'Geral';

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!item || quantidade <= 0) {
      Swal.fire('Erro', 'Preencha os campos corretamente', 'error');
      return;
    }

    try {
      const response = await fetch('http://localhost:8080/api/financeiro/pedidos', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          unidadeId: user.idUnidade,
          item: `[${labelCategoria}] ${item}`,
          quantidade,
          tipo: labelCategoria
        })
      });

      if (response.ok) {
        Swal.fire('Sucesso', 'Solicitação enviada!', 'success');
        navigate('/home');
      }
    } catch (error) {
      Swal.fire('Erro', 'Falha ao conectar com o servidor', 'error');
    }
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Solicitação Financeira: {labelCategoria}</h2></center></div>
      <br />
      <center>
        <form onSubmit={handleSubmit} style={{ width: '50%' }}>
          <div style={{ marginBottom: '1rem' }}>
            <label style={{ display: 'block' }}>Item / Descrição:</label>
            <input 
              type="text" 
              className="select" 
              style={{ width: '100%', color: 'white' }}
              value={item} 
              onChange={(e) => setItem(e.target.value)} 
            />
          </div>
          <div style={{ marginBottom: '1.5rem' }}>
            <label style={{ display: 'block' }}>Quantidade:</label>
            <input 
              type="number" 
              className="select"
              style={{ width: '100%', color: 'white' }}
              value={quantidade} 
              onChange={(e) => setQuantidade(e.target.value)} 
            />
          </div>
          <button type="submit" className="button">Enviar</button>
          <button type="button" className="button" onClick={() => navigate('/home')}>Voltar</button>
        </form>
      </center>
    </div>
  );
};

export default SolicitacoesFinanceiro;
