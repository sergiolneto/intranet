import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import Navbar from '../../components/Navbar';
import { useAuth } from '../../context/AuthContext';

const ListaUsuarios = () => {
  const { user } = useAuth();
  const navigate = useNavigate();
  const [usuarios, setUsuarios] = useState([]);

  const permLabels = {
    0: 'Administrador',
    1: 'Padrão',
    2: 'Diretoria',
    4: 'RH',
    5: 'Técnico TI'
  };

  const unidadeLabels = {
    1: 'Unidade Centro',
    2: 'Unidade Norte'
  };

  useEffect(() => {
    const fetchUsers = async () => {
      try {
        const response = await fetch('http://localhost:8080/api/users');
        if (response.ok) {
          const data = await response.json();
          setUsuarios(data);
        }
      } catch (error) {
        console.error("Erro ao carregar usuários", error);
      }
    };
    fetchUsers();
  }, []);

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Gestão de Usuários</h2></center></div>
      <br />
      <center>
        <div style={{ width: '80%' }}>
            <button className="button" style={{ float: 'right', marginBottom: '10px' }} onClick={() => navigate('/admin/cadastro')}>Novo Usuário</button>
            <table>
            <thead>
                <tr>
                <th>Nome Real</th>
                <th>Login</th>
                <th>Permissão</th>
                <th>Unidade</th>
                <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {usuarios.length > 0 ? usuarios.map(u => (
                <tr key={u.userName}>
                    <td>{u.realName}</td>
                    <td>{u.userName}</td>
                    <td>{permLabels[u.idPerm] || u.idPerm}</td>
                    <td>{unidadeLabels[u.idUnidade] || u.idUnidade}</td>
                    <td>{u.ativo ? 'Ativo' : 'Inativo'}</td>
                </tr>
                )) : (
                <tr><td colSpan="5">Carregando usuários...</td></tr>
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

export default ListaUsuarios;
