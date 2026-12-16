import { NavLink, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import Login from '../pages/Login';
// import Register from '../pages/Register';

export default function Layout({ children }) {
  const { logout, user } = useAuth();
  const navigate = useNavigate();

  async function handleLogout() {
    await logout();
    navigate('/login');
  }
  return (
    <header class="border-b border-chalkline bg-floodlight/95 backdrop-blur sticky top-0 z-30">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a aria-current="page" class="font-display text-2xl tracking-wide text-pitch active" href="fixture-list.html" data-discover="true">FWC26</a>
                <nav class="hidden sm:flex items-center gap-6 font-medium text-ink/70">
                <a aria-current="page" class="text-pitch active" href="fixture-list.html" data-discover="true">Fixtures</a>
                </nav>
            </div>
            <div class="flex items-center gap-6">
                <a href={Login} class="hover:text-pitch transition-colors">Login</a>
                <a href={Register} class="hover:text-pitch transition-colors">Register</a>
            </div>
        </div>
    </header>
  );
}