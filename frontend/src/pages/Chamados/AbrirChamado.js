import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

const AbrirChamado = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  
  const [topico, setTopico] = useState('');
  const [subTopico, setSubTopico] = useState('');
  const [descricao, setDescricao] = useState('');

  const subOptions = {
    'Easy Work': ['Licença', 'Travando', 'Lentidão', 'Não armazena fichas', 'Outros'],
    'Easy Print': ['Licença', 'Travando', 'Lentidão', 'Não salva no banco', 'Trocar Impressora', 'Outros'],
    'Easy Ceph': ['Licença', 'Travando', 'Lentidão', 'Outros'],
    'Monitor': ['Piscando', 'Não Funciona', 'Mudando Cor', 'Outros'],
    'Mouse': ['Quebrado', 'Cabo Curto', 'Mal Contato', 'Outros'],
    'Teclado': ['Quebrado', 'Cabo Curto', 'Mal Contato', 'Outros'],
    'Impressora': ['Não Imprime', 'Travando', 'Folha em branco', 'Outros'],
    'RX': ['Digitando paciente', 'Travando', 'Problemas Software', 'Outros'],
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!topico || !descricao) {
      Swal.fire('Erro', 'Preencha os campos obrigatórios', 'error');
      return;
    }

    try {
      const response = await fetch('http://localhost:8080/api/chamados', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          topico,
          assunto: subTopico || 'Outros',
          descricao,
          cliente: user.realName
        })
      });

      if (response.ok) {
        Swal.fire('Sucesso', 'Chamado aberto com sucesso!', 'success');
        navigate('/chamados/status');
      }
    } catch (error) {
      Swal.fire('Erro', 'Falha ao conectar com o servidor', 'error');
    }
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Abertura de chamados</h2></center></div>
      <br />
      <center>
        <form onSubmit={handleSubmit}>
          <select 
            className="select" 
            value={topico} 
            onChange={(e) => { setTopico(e.target.value); setSubTopico(''); }}
          >
            <option value="" disabled>Selecione o Tópico</option>
            {Object.keys(subOptions).map(opt => <option key={opt} value={opt}>{opt}</option>)}
            <option value="Outros">Outros</option>
          </select>
          <br />
          
          {subOptions[topico] && (
            <>
              <select 
                className="select" 
                value={subTopico} 
                onChange={(e) => setSubTopico(e.target.value)}
              >
                <option value="" disabled>Selecione o Problema</option>
                {subOptions[topico].map(sub => <option key={sub} value={sub}>{sub}</option>)}
              </select>
              <br />
            </>
          )}

          <textarea 
            placeholder="Descreva o problema aqui..." 
            value={descricao} 
            onChange={(e) => setDescricao(e.target.value)}
            style={{ width: '75%', height: '150px', marginTop: '10px' }}
          ></textarea>
          <br /><br />
          
          <button type="submit" className="button">Enviar</button>
          <button type="button" className="button" onClick={() => navigate('/home')}>Voltar</button>
        </form>
      </center>
    </div>
  );
};

export default AbrirChamado;
