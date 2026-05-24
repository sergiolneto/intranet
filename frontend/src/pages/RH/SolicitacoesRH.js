import React, { useState } from 'react';
import { useNavigate, useLocation } from 'react-router-dom';
import Swal from 'sweetalert2';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

const SolicitacoesRH = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const location = useLocation();
  
  // Try to get the type from the URL query params or route
  const searchParams = new URLSearchParams(location.search);
  const typeParam = searchParams.get('tipo');

  const [tipo, setTipo] = useState(typeParam || '');
  const [dataInicio, setDataInicio] = useState('');
  const [dataFim, setDataFim] = useState('');

  const tiposSolicitacao = [
    { value: 'fer', label: 'Solicitação de Férias' },
    { value: 'cont', label: 'Contratação de Pessoal' },
    { value: 'mov', label: 'Substituição de Pessoal' },
    { value: 'emp', label: 'Empréstimo de Pessoal' },
    { value: 'uni', label: 'Uniformes' },
    { value: 'reu', label: 'Solicitação de Reunião' },
    { value: 'manu', label: 'Manutenção' },
    { value: 'req', label: 'Solicitação de Material' }
  ];

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!tipo || !dataInicio) {
      Swal.fire('Erro', 'Preencha os campos obrigatórios', 'error');
      return;
    }

    try {
      const response = await fetch('http://localhost:8080/api/rh/solicitacoes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          idColaborador: user.userName,
          tipo: tiposSolicitacao.find(t => t.value === tipo)?.label || tipo,
          dataInicio,
          dataFim: dataFim || 'N/A'
        })
      });

      if (response.ok) {
        Swal.fire('Sucesso', 'Solicitação de RH enviada!', 'success');
        navigate('/home');
      }
    } catch (error) {
      Swal.fire('Erro', 'Falha ao conectar com o servidor', 'error');
    }
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Recursos Humanos</h2></center></div>
      <br />
      <center>
        <form onSubmit={handleSubmit} style={{ width: '50%' }}>
          <div style={{ marginBottom: '1rem' }}>
            <label style={{ display: 'block' }}>Tipo de Solicitação:</label>
            <select 
              className="select" 
              style={{ width: '100%' }}
              value={tipo} 
              onChange={(e) => setTipo(e.target.value)}
            >
              <option value="" disabled>Selecione o tipo</option>
              {tiposSolicitacao.map(t => (
                <option key={t.value} value={t.value}>{t.label}</option>
              ))}
            </select>
          </div>
          
          <div style={{ marginBottom: '1rem' }}>
            <label style={{ display: 'block' }}>Data Início / Referência:</label>
            <input 
              type="date" 
              className="select"
              style={{ width: '100%', color: 'white' }}
              value={dataInicio} 
              onChange={(e) => setDataInicio(e.target.value)} 
            />
          </div>

          <div style={{ marginBottom: '1.5rem' }}>
            <label style={{ display: 'block' }}>Data Fim (se aplicável):</label>
            <input 
              type="date" 
              className="select"
              style={{ width: '100%', color: 'white' }}
              value={dataFim} 
              onChange={(e) => setDataFim(e.target.value)} 
            />
          </div>

          <button type="submit" className="button">Enviar Solicitação</button>
          <button type="button" className="button" onClick={() => navigate('/home')}>Voltar</button>
        </form>
      </center>
    </div>
  );
};

export default SolicitacoesRH;
