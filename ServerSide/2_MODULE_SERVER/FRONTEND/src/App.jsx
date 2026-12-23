import { useState } from 'react'
import { BrowserRouter, Routes, Route, Navigate, Outlet, Link, useNavigate, Router, NavLink } from 'react-router-dom';
import api from './api';
import Login from './pages/Login'
import Dashboard from './pages/Dashboard'
import heroImg from './assets/hero.png'
import reactLogo from './assets/react.svg'
import viteLogo from './assets/vite.svg'
import './App.css'

function Layout(){
  const navigate = useNavigate();
  if (!localStorage.getItem('token')) return <Navigate to="/login" replace />;

  async function logout() {
    await api.post('/logout');
    localStorage.clear();
    navigate('/login')    
  }

  return (
    <div className='app-layout'>
      <aside className='sidebar'>
        <div className='sidebar-logo'>NutriTrack</div>
        <nav className='nav-menu'>
          <NavLink to='/' className='nav-item'>Dashboard</NavLink>
          {localStorage.getItem('role') === 'admin' && (
            <NavLink to='/providers' className='nav-item'>Providers</NavLink>
          )}
        </nav>
        <div className='sidebar-footer'>
          <button onClick={logout} className='nav-item logout'>logout</button>
        </div>
      </aside>
      <main className='main-content'><Outlet /></main>
    </div>
  );
}

  function NotFound(){
    return(
    <>
     <title>Page Not Found</title>
     <h1>Page Not Found</h1>
     <Link to="/">Back to Home</Link>
    </>
    );
  }

  export default function App(){
    return(
      <BrowserRouter>
        <Routes>
          <Route path='/login' element={<Login />} />
          <Route element={<Layout />}>
            <Route path='/' element={<Dashboard />} />
            <Route path='/providers' element={<h1>Providers</h1>} />
          </Route>
          <Route path='*' element={<NotFound />} />
        </Routes>
      </BrowserRouter>
    );
  }

