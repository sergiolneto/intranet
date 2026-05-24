import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';
import Navbar from '../../components/Navbar';

const CadastroUsuario = () => {
  const navigate = useNavigate();
  const [formData, setFormData] = useState({
    userName: '',
    password: '',
    realName: '',
    idUnidade: '',
    idPerm: '',
    ativo: true
  });

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const response = await fetch('http://localhost:8080/api/users', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData),
      });

      if (response.ok) {
        Swal.fire('Sucesso', 'Usuário cadastrado com sucesso!', 'success');
        navigate('/admin/usuarios');
      } else {
        const errorMsg = await response.text();
        Swal.fire('Erro', errorMsg || 'Falha ao cadastrar usuário no servidor.', 'error');
      }
    } catch (error) {
      Swal.fire('Erro', 'Erro de conexão com o servidor.', 'error');
    }
  };

  return (
    <div>
      <Navbar onInativo={() => navigate('/login')} />
      <div id="header"><center><h2>Cadastro de Usuário</h2></center></div>
      <br />
      <center>
        <form onSubmit={handleSubmit} style={{ width: '40%' }}>
          <input className="select" style={{width:'100%', marginBottom:'10px', color:'white'}} name="realName" placeholder="Nome Real" onChange={handleChange} required />
          <input className="select" style={{width:'100%', marginBottom:'10px', color:'white'}} name="userName" placeholder="Login / Usuário" onChange={handleChange} required />
          <input className="select" style={{width:'100%', marginBottom:'10px', color:'white'}} name="password" type="password" placeholder="Senha" onChange={handleChange} required />
          
          <select className="select" style={{width:'100%', marginBottom:'10px'}} name="idUnidade" onChange={handleChange} required>
            <option value="">Selecione a Unidade</option>
            <option value="1">Unidade Centro</option>
            <option value="2">Unidade Norte</option>
          </select>

          <select className="select" style={{width:'100%', marginBottom:'20px'}} name="idPerm" onChange={handleChange} required>
            <option value="">Selecione a Permissão</option>
            <option value="0">Administrador</option>
            <option value="5">Técnico TI</option>
            <option value="4">RH</option>
            <option value="3">Financeiro</option>
            <option value="2">Diretoria</option>
            <option value="6">Vendedor</option>
            <option value="1">Padrão</option>
          </select>

          <button type="submit" className="button">Cadastrar</button>
        </form>
      </center>
    </div>
  );
};

export default CadastroUsuario;
