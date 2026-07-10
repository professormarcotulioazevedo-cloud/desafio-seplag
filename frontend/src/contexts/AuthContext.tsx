import { createContext, useContext, useMemo, useState } from 'react';
import { request } from '../lib/api';

type AuthContextValue = {
  isAuthenticated: boolean;
  username: string | null;
  login: (email: string, password: string) => Promise<void>;
  logout: () => void;
};

const AuthContext = createContext<AuthContextValue | null>(null);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [token, setToken] = useState(localStorage.getItem('jwt'));
  const [username, setUsername] = useState(localStorage.getItem('preferred_username'));

  const isExpired = () => {
    const expiresAt = localStorage.getItem('jwt_expires_at');
    return expiresAt ? new Date(expiresAt).getTime() <= Date.now() : false;
  };

  const value = useMemo<AuthContextValue>(() => ({
    isAuthenticated: Boolean(token) && !isExpired(),
    username,
    login: async (email, password) => {
      const data = await request<{ token: string; expires_at: string; preferred_username: string }>('/auth/login', {
        method: 'POST',
        body: JSON.stringify({ email, password }),
      });
      localStorage.setItem('jwt', data.token);
      localStorage.setItem('jwt_expires_at', data.expires_at);
      localStorage.setItem('preferred_username', data.preferred_username);
      setToken(data.token);
      setUsername(data.preferred_username);
    },
    logout: () => {
      localStorage.removeItem('jwt');
      localStorage.removeItem('jwt_expires_at');
      localStorage.removeItem('preferred_username');
      setToken(null);
      setUsername(null);
    },
  }), [token, username]);

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) throw new Error('useAuth deve ser usado dentro de AuthProvider');
  return context;
}
