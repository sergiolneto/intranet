import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Navbar from '../../components/Navbar';
import { useAuth } from '../../context/AuthContext';

const RelatorioPonto = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [registros, setRegistros] = useState([]);
  const [loading, setLoading] = useState(true);
  const [filterUser, setFilterUser] = useState('');

  useEffect(() => {
    const fetchAll = async () => {
      try {
        const response = await fetch('http://localhost:8080/api/ponto/todos');
        if (response.ok) {
          const data = await response.json();
          setRegistros(data.sort((a, b) => b.dataHora.localeCompare(a.dataHora)));
        }
      } catch (error) {
        console.error("Erro ao carregar relatorio de ponto", error);
      } finally {
        setLoading(false);
      }
    };
    fetchAll();
  }, []);

  const filtered = registros.filter(r => 
    r.userName.toLowerCase().includes(filterUser.toLowerCase()) || 
    r.realName.toLowerCase().includes(filterUser.toLowerCase())
  );

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Relatório Geral de Ponto</h2></center></div>
      <br />
      <center>
        <div style={{ width: '80%' }}>
            <div style={{ marginBottom: '20px', textAlign: 'left' }}>
                <input 
                    className="select" 
                    style={{ width: '300px', color: 'white' }} 
                    placeholder="Filtrar por nome ou usuário..." 
                    value={filterUser}
                    onChange={(e) => setFilterUser(e.target.value)}
                />
            </div>
            <table>
            <thead>
                <tr>
                <th>Colaborador</th>
                <th>Usuário</th>
                <th>Data / Hora</th>
                <th>Tipo</th>
                </tr>
            </thead>
            <tbody>
                {filtered.length > 0 ? filtered.map(r => (
                <tr key={r.id}>
                    <td>{r.realName}</td>
                    <td>{r.userName}</td>
                    <td>{r.dataHora}</td>
                    <td style={{ color: r.tipo === 'ENTRADA' ? 'green' : 'red', fontWeight: 'bold' }}>{r.tipo}</td>
                </tr>
                )) : (
                <tr><td colSpan="4">{loading ? 'Carregando...' : 'Nenhum registro encontrado.'}</td></tr>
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

export default RelatorioPonto;
