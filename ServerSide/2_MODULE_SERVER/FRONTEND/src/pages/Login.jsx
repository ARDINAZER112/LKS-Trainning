import { useState } from "react";
import { Navigate, useNavigate } from "react-router-dom";
import api from '../api'

export default function Login(){
    const [form, setForm] = useState({ email: '', password: ''});
    const [message, setMessage] = useState('');
    const [errors, setErrors] = useState({});
    const navigate = useNavigate();
    
    if (localStorage.getItem('token')) return <Navigate to='/' replace />;

    const change = (e) => setForm({ ...form, [e.target.name]: e.target.value });

    async function submit(e) {
        e.preventDefault();
        setMessage('');
        setErrors({});
        try {
            const res = await api.post('/login', form);
            localStorage.setItem('token', res.data.data.token);
            localStorage.setItem('role', res.data.data.role);
            navigate('/');
        } catch (err) {
            setMessage(err.response?.data.message ?? 'Server cannot be reached');
            setErrors(err.response?.data.errors ?? {});
        }
    }

    return(
    <div className="auth-wrapper">
        <div className="card" style={{width: '100%', maxWidth: '400px', padding: '2.5rem 2rem',}}>
            <div style={{textAlign: 'center', marginBottom: '2rem',}}>
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)"
                    strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
                <h2 style={{marginTop: '1rem', marginBottom: '0.25rem',}}>Welcome Back</h2>
                <p style={{fontSize: '0.875rem',}}>Login to monitor the program</p>
            </div>

            <form onSubmit={submit} noValidate>
                {message && <p style={{color: 'red'}}>{message}</p>}
                <div className="form-group">
                    <label htmlFor="email">Email Address</label>
                    <input type="email" id="email" placeholder="admin@mealprogram.gov" name="email" value={form.email} onChange={change} />
                    <small style={{color: 'red'}}>{errors.email?.[0]}</small>
                </div>
                <div className="form-group" style={{marginBottom: '2rem',}}>
                    <label htmlFor="password">Password</label>
                    <input type="password" id="password" placeholder="4kuC!nt4MBG" name="password" value={form.password} onChange={change} />
                    <small style={{color: 'red'}}>{errors.password?.[0]}</small>
                </div>
                <button type="submit" className="btn btn-primary" style={{width: '100%',}}>Login</button>
            </form>
        </div>
    </div>
    )
}