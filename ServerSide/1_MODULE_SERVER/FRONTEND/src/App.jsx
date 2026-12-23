import { useState } from 'react'
import heroImg from './assets/hero.png'
import reactLogo from './assets/react.svg'
import viteLogo from './assets/vite.svg'
import './App.css'
import Login from './pages/Login'
import Dashboard from './pages/Dashboard'
import Providers from './pages/Providers'
import Providers_add from './pages/Providers-add'
import Providers_edit from './pages/Providers-edit'

function App() {
  const [count, setCount] = useState(0)

  return (
    <>
    <Login />
    <Dashboard/>
    <Providers/>
    <Providers_add/>
    <Providers_edit/>
    </>
  )
}

export default App
