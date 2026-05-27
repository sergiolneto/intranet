import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Navbar from '../../components/Navbar';
import { useAuth } from '../../context/AuthContext';
import { useFlags } from '../../context/FlagsContext';

const Ranking = () => {
  const { user } = useAuth();
  const { flags } = useFlags();
  const navigate = useNavigate();
  const [ranking, setRanking] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (!flags.gamificacao) {
      navigate('/home');
      return;
    }

    const fetchRanking = async () => {
      try {
        const response = await fetch('http://localhost:8080/api/pontos/ranking');
        if (response.ok) {
          const data = await response.json();
          setRanking(data);
        }
      } catch (error) {
        console.error("Erro ao carregar ranking", error);
      } finally {
        setLoading(false);
      }
    };
    fetchRanking();
  }, [flags, navigate]);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>🏆 Ranking de Performance</h2></center></div>
      <br />
      <center>
        <div style={{ width: '60%' }}>
            <p style={{ color: '#64748b', marginBottom: '20px' }}>
                Acumule pontos realizando vendas e encerrando chamados no Service Desk!
            </p>
            <table className="premium-table">
            <thead>
                <tr>
                <th style={{ width: '80px' }}>Posição</th>
                <th>Colaborador</th>
                <th>Pontuação Total</th>
                <th>Última Atualização</th>
                </tr>
            </thead>
            <tbody>
                {ranking.length > 0 ? ranking.map((r, index) => (
                <tr key={r.userName} style={{ background: r.userName === user?.userName ? '#fef3c7' : 'transparent' }}>
                    <td style={{ textAlign: 'center', fontWeight: 'bold' }}>
                        {index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : index + 1}
                    </td>
                    <td>{r.userName}</td>
                    <td style={{ fontWeight: 'bold', color: 'var(--accent-hover)' }}>{r.totalPontos} pts</td>
                    <td>{r.lastUpdate}</td>
                </tr>
                )) : (
                <tr><td colSpan="4">{loading ? 'Carregando ranking...' : 'Nenhum dado disponível.'}</td></tr>
                )}
            </tbody>
            </table>
            <br />
            <button className="button" onClick={() => navigate('/home')}>Voltar para Dashboard</button>
        </div>
      </center>
    </div>
  );
};

export default Ranking;
