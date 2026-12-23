import { useState } from 'react'
import '../assets/style.css'
import App from '../App'
import Providers from './Providers'
import Login from './Login'
import SideBar from '../components/SideBar'
import { total_issue, total_provider, total_ratings, total_score } from '../api'

export default App (
<body>
    <div className="app-layout">
        <SideBar/>
        <main className="main-content">
            <h1>Dashboard Overview</h1>

            <div className="grid-4">
                <div className="card metric-card">
                    <span className="metric-title">Total Providers</span>
                    <span className="metric-value">{{total_provider}}</span>
                </div>
                <div className="card metric-card">
                    <span className="metric-title">Total Ratings</span>
                    <span className="metric-value">{{total_ratings}}</span>
                </div>
                <div className="card metric-card">
                    <span className="metric-title">Total Issues Reported</span>
                    <span className="metric-value">{{total_issue}}</span>
                </div>
                <div className="card metric-card">
                    <span className="metric-title">Average Score</span>
                    <span className="metric-value">{{total_score}} <span
                            style="font-size:1rem; color:var(--text-secondary); font-weight:500;">/ 5.0</span></span>
                </div>
            </div>

            <div className="grid-2">
                <div className="card">
                    <h2>Top Providers Ranking</h2>
                    <div className="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Provider Name</th>
                                    <th>Score</th>
                                    <th>Ratings</th>
                                    <th>Issues</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>FreshFoods Catering</td>
                                    <td><span className="status-badge">4.99</span></td>
                                    <td>1,204</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>GreenBites Kitchen</td>
                                    <td><span className="status-badge">4.95</span></td>
                                    <td>940</td>
                                    <td>1</td>
                                </tr>
                                <tr>
                                    <td>EduMeal Partners</td>
                                    <td><span className="status-badge">4.91</span></td>
                                    <td>856</td>
                                    <td>0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
)