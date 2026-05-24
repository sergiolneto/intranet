import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import Navbar from '../../components/Navbar';

const PainelTalentos = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [solicitacoes, setSolicitacoes] = useState([]);

  useEffect(() => {
    const fetchSolicitacoes = async () => {
      try {
        const response = await fetch('http://localhost:8080/api/rh/solicitacoes');
        if (response.ok) {
          const data = await response.json();
          // Filter logic: if user is not RH (perm 4) or Admin (perm 0), show only their own
          if (user.idPerm !== 0 && user.idPerm !== 4) {
            setSolicitacoes(data.filter(s => s.idColaborador === user.userName));
          } else {
            setSolicitacoes(data);
          }
        }
      } catch (error) {
        console.error("Error fetching RH solicitations", error);
      }
    };
    fetchSolicitacoes();
  }, [user]);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Talentos Humanos - Painel de Controle</h2></center></div>
      <br />
      <center>
        <table>
          <thead>
            <tr>
              <th>Colaborador</th>
              <th>Tipo</th>
              <th>Data Início</th>
              <th>Data Fim</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            {solicitacoes.length > 0 ? solicitacoes.map(s => (
              <tr key={s.id}>
                <td>{s.idColaborador}</td>
                <td>{s.tipo}</td>
                <td>{s.dataInicio}</td>
                <td>{s.dataFim}</td>
                <td>{s.status}</td>
              </tr>
            )) : (
              <tr><td colSpan="5">Nenhuma solicitação encontrada.</td></tr>
            )}
          </tbody>
        </table>
        <br />
        <button className="button" onClick={() => navigate('/home')}>Voltar</button>
      </center>
    </div>
  );
};

export default PainelTalentos;
