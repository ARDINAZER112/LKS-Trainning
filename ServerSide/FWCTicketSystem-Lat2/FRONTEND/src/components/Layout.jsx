import { Link, NavLink, Outlet, useNavigate } from "react-router-dom";
import { useAuth } from "../auth.jsx";

export default function Layout() {
  const { user, logout, openAdmin } = useAuth();
  const navigate = useNavigate();

  const onLogout = async () => {
    await logout();
    navigate("/login");
  };

  return (
    <>
      <header className="border-b border-chalkline bg-floodlight/95 backdrop-blur sticky top-0 z-30">
        <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
          <div className="flex items-center gap-6">
            <Link to="/" className="font-display text-2xl tracking-wide text-pitch">FWC26</Link>
            <nav className="hidden sm:flex items-center gap-6 font-medium text-ink/70">
              <NavLink to="/" end className={({ isActive }) => (isActive ? "text-pitch" : "")}>Fixtures</NavLink>
            </nav>
          </div>
          <div className="flex items-center gap-6">
            {user ? (
              <>
                <Link to="/my-bookings" className="hover:text-pitch transition-colors">My Bookings</Link>
                {user.is_admin && (
                  <button type="button" onClick={openAdmin} className="hover:text-pitch transition-colors">Admin</button>
                )}
                <span>{user.name}</span>
                <button type="button" onClick={onLogout} className="hover:text-pitch transition-colors">Logout</button>
              </>
            ) : (
              <>
                <Link to="/login" className="hover:text-pitch transition-colors">Login</Link>
                <Link to="/register" className="hover:text-pitch transition-colors">Register</Link>
              </>
            )}
          </div>
        </div>
      </header>
      <main className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10">
        <Outlet />
      </main>
    </>
  );
}
