import { render, screen } from '@testing-library/react';
import App from './App';

jest.mock('react-router-dom', () => ({
  BrowserRouter: ({ children }) => <div>{children}</div>,
  Routes: ({ children }) => <div>{children}</div>,
  Route: ({ element }) => element,
  Navigate: () => null,
  Link: ({ to, children }) => <a href={to}>{children}</a>,
  useNavigate: () => jest.fn(),
  useParams: () => ({}),
  useSearchParams: () => [new URLSearchParams(), jest.fn()],
}));

jest.mock('./context/AuthContext', () => ({
  useAuth: () => ({
    user: null,
    login: jest.fn(),
    logout: jest.fn(),
  }),
}));

jest.mock('./context/FlagsContext', () => ({
  useFlags: () => ({
    flags: {
      financeiro: true,
      secretaria: true,
      convenios: true,
      servicedesk: true,
      diretoria: true,
      rh: true,
      vendas: true,
    },
    loading: false,
  }),
}));

test('renders login header when unauthenticated', () => {
  render(<App />);
  const headerElement = screen.getByText(/INTRANET/i);
  expect(headerElement).toBeInTheDocument();
});
