import { useState, useEffect } from 'react'
import '../assets/style.css'
import App from '../App'
import SideBar from '../components/SideBar'

export default App (
        <div className="auth-wrapper">
            <div className="card" style="width: 100%; max-width: 400px; padding: 2.5rem 2rem;">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--primary-color)"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                    <h2 style="margin-top: 1rem; margin-bottom: 0.25rem;">Welcome Back</h2>
                    <p style="font-size: 0.875rem;">Login to monitor the program</p>
                </div>

                <form action="dashboard.html">
                    <div className="form-group">
                        <label for="email">Email Address</label>
                        {/* <input type="email" id="email" placeholder="admin@mealprogram.gov" required> */}
                    </div>
                    <div className="form-group" style="margin-bottom: 2rem;">
                        <label for="password">Password</label>
                        {/* <input type="password" id="password" placeholder="4kuC!nt4MBG" required> */}
                    </div>
                    <button type="submit" className="btn btn-primary" style="width: 100%;">Login</button>
                </form>
            </div>
        </div>
)
