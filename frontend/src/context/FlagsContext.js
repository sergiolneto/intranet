import React, { createContext, useState, useContext, useEffect } from 'react';

const FlagsContext = createContext();

// Default: all modules enabled while loading
const DEFAULT_FLAGS = {
  financeiro: true,
  secretaria: true,
  convenios: true,
  servicedesk: true,
  diretoria: true,
  rh: true,
  vendas: true,
  gamificacao: true,
  estoque: true,
};

export const FlagsProvider = ({ children }) => {
  const [flags, setFlags] = useState(DEFAULT_FLAGS);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch('http://localhost:8080/api/config/flags')
      .then(res => res.json())
      .then(data => {
        setFlags(data);
        setLoading(false);
      })
      .catch(() => {
        // On error, keep defaults (all enabled)
        setLoading(false);
      });
  }, []);

  return (
    <FlagsContext.Provider value={{ flags, loading }}>
      {children}
    </FlagsContext.Provider>
  );
};

export const useFlags = () => useContext(FlagsContext);
