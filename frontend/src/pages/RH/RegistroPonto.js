import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';
import Navbar from '../../components/Navbar';
import { useAuth } from '../../context/AuthContext';

const RegistroPonto = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [currentTime, setCurrentTime] = useState(new Date());
  const [registros, setRegistros] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const timer = setInterval(() => setCurrentTime(new Date()), 1000);
    return () => clearInterval(timer);
  }, []);

  const fetchMeusRegistros = async () => {
    try {
      const response = await fetch(`http://localhost:8080/api/ponto/meus-registros/${user.userName}`);
      if (response.ok) {
        const data = await response.json();
        // Sort by dataHora descending
        setRegistros(data.sort((a, b) => b.dataHora.localeCompare(a.dataHora)));
      }
    } catch (error) {
      console.error("Erro ao carregar registros de ponto", error);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    if (user) fetchMeusRegistros();
  }, [user]);

  const handleRegistrar = async (tipo) => {
    try {
      const response = await fetch('http://localhost:8080/api/ponto/registrar', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          userName: user.userName,
          realName: user.realName,
          tipo
        })
      });

      if (response.ok) {
        Swal.fire('Sucesso!', `Ponto de ${tipo} registrado com sucesso!`, 'success');
        fetchMeusRegistros();
      } else {
        Swal.fire('Erro', 'Falha ao registrar ponto.', 'error');
      }
    } catch (error) {
      Swal.fire('Erro', 'Erro de conexão com o servidor.', 'error');
    }
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Registro de Ponto Eletrônico</h2></center></div>
      <br />
      <center>
        <div style={{ background: '#1e293b', color: 'white', padding: '20px', borderRadius: '12px', width: '300px', marginBottom: '30px', boxShadow: '0 4px 6px rgba(0,0,0,0.1)' }}>
          <h1 style={{ fontSize: '3rem', margin: '0' }}>{currentTime.toLocaleTimeString('pt-BR')}</h1>
          <p style={{ margin: '10px 0 0 0', opacity: 0.8 }}>{currentTime.toLocaleDateString('pt-BR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</p>
        </div>

        <div style={{ display: 'flex', gap: '20px', justifyContent: 'center', marginBottom: '40px' }}>
          <button className="button" style={{ background: 'var(--success)', padding: '20px 40px', fontSize: '1.2rem' }} onClick={() => handleRegistrar('ENTRADA')}>
            📥 Registrar Entrada
          </button>
          <button className="button" style={{ background: 'var(--danger)', padding: '20px 40px', fontSize: '1.2rem' }} onClick={() => handleRegistrar('SAIDA')}>
            📤 Registrar Saída
          </button>
        </div>

        <div style={{ width: '80%' }}>
          <h3>Meus Registros Recentes</h3>
          <table>
            <thead>
              <tr>
                <th>Data / Hora</th>
                <th>Tipo</th>
              </tr>
            </thead>
            <tbody>
              {registros.length > 0 ? registros.map(r => (
                <tr key={r.id}>
                  <td>{r.dataHora}</td>
                  <td style={{ color: r.tipo === 'ENTRADA' ? 'green' : 'red', fontWeight: 'bold' }}>{r.tipo}</td>
                </tr>
              )) : (
                <tr><td colSpan="2">{loading ? 'Carregando...' : 'Nenhum registro encontrado.'}</td></tr>
              )}
            </tbody>
          </table>
          <br />
          <button className="button" onClick={() => navigate('/home')}>Voltar para Home</button>
        </div>
      </center>
    </div>
  );
};

export default RegistroPonto;
