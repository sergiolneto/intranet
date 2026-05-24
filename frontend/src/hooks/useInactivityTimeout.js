import { useEffect, useCallback } from 'react';

const useInactivityTimeout = (onTimeout, timeoutMs = 15 * 60 * 1000) => {
  const resetTimer = useCallback(() => {
    if (window.inactivityTimer) {
      clearTimeout(window.inactivityTimer);
    }
    window.inactivityTimer = setTimeout(() => {
      onTimeout();
    }, timeoutMs);
  }, [onTimeout, timeoutMs]);

  useEffect(() => {
    const events = ['mousemove', 'keydown', 'mousedown', 'touchstart'];
    
    events.forEach(event => window.addEventListener(event, resetTimer));
    resetTimer();

    return () => {
      events.forEach(event => window.removeEventListener(event, resetTimer));
      if (window.inactivityTimer) {
        clearTimeout(window.inactivityTimer);
      }
    };
  }, [resetTimer]);

  return resetTimer;
};

export default useInactivityTimeout;
