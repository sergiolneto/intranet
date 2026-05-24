import React, { useState, useEffect } from 'react';
import Swal from 'sweetalert2';
import Navbar from '../components/Navbar';
import { useAuth } from '../context/AuthContext';
import useInactivityTimeout from '../hooks/useInactivityTimeout';

const Home = () => {
  const { user, logout } = useAuth();
  const [greeting, setGreeting] = useState('');

  const handleInativo = () => {
    Swal.fire({
      title: "Insira sua senha:",
      input: 'password',
      inputPlaceholder: 'digite sua senha',
      icon: 'warning',
      inputAttributes: {
        autocapitalize: 'off'
      },
      allowOutsideClick: false,
      allowEscapeKey: false,
      showCancelButton: true,
      confirmButtonText: 'OK',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed && result.value) {
        Swal.fire('Liberado', 'Continue as atividades', 'success');
      } else if (result.isDismissed || !result.value) {
        logout();
      }
    });
  };

  useInactivityTimeout(handleInativo, 30 * 60 * 1000); // 30 minutes example

  useEffect(() => {
    const hours = new Date().getHours();
    if (hours < 12) setGreeting('Bom Dia');
    else if (hours < 18) setGreeting('Boa Tarde');
    else setGreeting('Boa Noite');
  }, []);

  return (
    <div>
      <Navbar onInativo={handleInativo} />
      
      <div id="conteudo-left"></div>
      
      <div id="conteudo-rigth">
        <h1>
          {greeting}, {user?.realName || 'Teste'}!
        </h1>
      </div>
      
      <div id="conteudo-centro">
        <iframe 
          title="Calendar"
          src="/calendar.html" 
          height="180" 
          width="250" 
          style={{ border: 'none' }}
        ></iframe>
      </div>
      
      <footer className="pe">
        <button 
          className="button" 
          style={{ background: 'none', border: 'none', cursor: 'pointer', color: 'black', textDecoration: 'underline' }}
          onClick={async () => {
            await logout();
          }}
        >
          Logout
        </button>
      </footer>
    </div>
  );
};

export default Home;
