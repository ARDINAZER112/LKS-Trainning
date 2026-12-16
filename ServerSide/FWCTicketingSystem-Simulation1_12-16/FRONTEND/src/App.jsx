import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom';
import { AuthProvider, useAuth } from './context/AuthContext';
import Layout from './components/layout';
import Login from './pages/Login';
import Bookings from './pages/Bookings.jsx';
import BookingsDetails from './pages/Bookings_Details.jsx';
import FixturesList from './pages/Fixture-List';
import FixtureDetails from './pages/Fixture';
import Register from './pages/register.jsx';
import NotFound from './pages/NotFound';

function Protected({ children }) {
  const { token } = useAuth();
  return token ? <Layout>{children}</Layout> : <Navigate to="/login" replace />;
}

function Guest({ children }) {
  const { token } = useAuth();
  return token ? <Navigate to="/" replace /> : children;
}

export default function App() {
  return (
    <AuthProvider>
      <BrowserRouter>
        <Routes>
          <Route path="/login" element={<Guest><Login /></Guest>} />
          <Route path="/" element={<Protected><Register /></Protected>} />
          <Route path="/fixtures" element={<Protected><FixturesList /></Protected>} />
          <Route path="/fixtures/:id" element={<Protected><FixtureDetails /></Protected>} />
          <Route path="/Bookings/:id" element={<Protected><BookingsDetails /></Protected>} />
          <Route path="/Bookings/" element={<Protected><Bookings /></Protected>} />
          <Route path="*" element={<NotFound />} />
        </Routes>
      </BrowserRouter>
    </AuthProvider>
  );
}