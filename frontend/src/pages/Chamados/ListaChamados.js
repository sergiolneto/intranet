import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

const ListaChamados = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [chamados, setChamados] = useState([]);

  const fetchChamados = async () => {
    try {
      const response = await fetch('http://localhost:8080/api/chamados');
      if (response.ok) {
        const data = await response.json();
        // Legacy filtering logic:
        // if user is not tech (perm 5) or admin (perm 0), show only their own
        if (user.idPerm !== 0 && user.idPerm !== 5) {
            setChamados(data.filter(c => c.cliente === user.realName && c.status !== 'Concluido'));
        } else {
            setChamados(data.filter(c => c.status !== 'Concluido'));
        }
      }
    } catch (error) {
      console.error("Failed to fetch tickets", error);
    }
  };

  useEffect(() => {
    fetchChamados();
  }, [user]);

  const handleAssumir = (id) => {
    Swal.fire({
      title: 'Assumir',
      text: "Deseja assumir esse chamado?",
      icon: 'info',
      showCancelButton: true,
      confirmButtonText: 'Assumir',
      cancelButtonText: 'Recusar'
    }).then(async (result) => {
      if (result.isConfirmed) {
        await fetch(`http://localhost:8080/api/chamados/${id}/assumir?tecnico=${user.realName}`, { method: 'PUT' });
        Swal.fire('Sucesso', 'Chamado assumido!', 'success');
        fetchChamados();
      }
    });
  };

  const handleEncerrar = (id) => {
    Swal.fire({
      title: "Descrever Solução do problema:",
      input: 'text',
      showCancelButton: true,
      confirmButtonText: 'Encerrar'
    }).then(async (result) => {
      if (result.isConfirmed && result.value) {
        await fetch(`http://localhost:8080/api/chamados/${id}/encerrar`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ resolucao: result.value })
        });
        Swal.fire('Encerrado', 'Chamado concluído com sucesso', 'success');
        fetchChamados();
      }
    });
  };

  const handleDetalhes = (desc, clie) => {
    Swal.fire({
      title: 'Descrição',
      text: `Detalhes: ${desc} | Aberto por: ${clie}`,
      icon: 'info'
    });
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"></div>
      <center>
        <table style={{ marginTop: '20px' }}>
          <thead>
            <tr>
              <th>Número chamado</th>
              <th>Data Abertura</th>
              <th>Tópico</th>
              <th>Assunto</th>
              <th>Técnico</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            {chamados.length > 0 ? chamados.map((c) => (
              <tr key={c.idCham}>
                <td>{c.idCham.substring(0, 8)}...</td>
                <td>{c.dataAbertura}</td>
                <td>{c.topico}</td>
                <td>{c.assunto}</td>
                <td>{c.tecnico || 'Pendente'}</td>
                <td>{c.status}</td>
                <td>
                  {(user.idPerm === 5 || user.idPerm === 0) && !c.tecnico && (
                    <button className='button' onClick={() => handleAssumir(c.idCham)}>Assumir</button>
                  )}
                  {(c.tecnico === user.realName || user.idPerm === 0) && (
                    <button className='button' onClick={() => handleEncerrar(c.idCham)}>Encerrar</button>
                  )}
                  {(user.idPerm === 5 || user.idPerm === 2 || user.idPerm === 0) && (
                    <button className='button' onClick={() => handleDetalhes(c.descric, c.cliente)}>Detalhes</button>
                  )}
                </td>
              </tr>
            )) : (
              <tr><td colSpan="7">Nenhum chamado encontrado.</td></tr>
            )}
          </tbody>
        </table>
        <br />
        <button className="button" onClick={() => navigate('/home')}>Voltar</button>
      </center>
    </div>
  );
};

export default ListaChamados;
