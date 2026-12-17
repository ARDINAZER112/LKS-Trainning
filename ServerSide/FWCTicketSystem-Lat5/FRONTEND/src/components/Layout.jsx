import { Link, NavLink, Outlet, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext.jsx";

const navClass = ({ isActive }) => (isActive ? "text-pitch active" : "");

export default function Layout() {
  const { isAuthenticated, user, logout } = useAuth();
  const navigate = useNavigate();

  const handleLogout = async () => {
    await logout();
    navigate("/login");
  };

  return (
    <>
      <header className="border-b border-chalkline bg-floodlight/95 backdrop-blur sticky top-0 z-30">
        <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
          <div className="flex items-center gap-6">
            <Link className="font-display text-2xl tracking-wide text-pitch" to="/">
              FWC26
            </Link>
            <nav className="hidden sm:flex items-center gap-6 font-medium text-ink/70">
              <NavLink to="/" end className={navClass}>
                Fixtures
              </NavLink>
              {isAuthenticated && (
                <NavLink to="/my-bookings" className={navClass}>
                  My Bookings
                </NavLink>
              )}
            </nav>
          </div>
          <div className="flex items-center gap-6">
            {isAuthenticated ? (
              <>
                <span className="hidden sm:inline text-sm text-ink/60">{user?.name}</span>
                <button
                  type="button"
                  data-testid="logout-trigger"
                  onClick={handleLogout}
                  className="hover:text-pitch transition-colors"
                >
                  Logout
                </button>
              </>
            ) : (
              <>
                <Link to="/login" className="hover:text-pitch transition-colors">
                  Login
                </Link>
                <Link to="/register" className="hover:text-pitch transition-colors">
                  Register
                </Link>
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
