import { useEffect, useState } from "react";
import api from '../api';

function ProviderTable({ title, rows, badge }) {
    return (
        <div className="card">
            <h2>{title}</h2>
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
                        {rows.map((p) => (
                            <tr key={p.provider_id}>
                                <td>{p.provider_name}</td>
                                <td><span className={badge}>{p.score.toFixed(2)}</span></td>
                                <td>{p.total_ratings}</td>
                                <td>{p.total_issue}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}

export default function Dashboard(){
    const [data, setData] = useState(null);
    const [error, setError] = useState('');

    useEffect(() => {
        Promise.all([
            api.get('/summary'),
            api.get('/providers/ranking'),
            api.get('/providers/problematic'),
        ])
        .then(([summary, ranking, problematic]) => 
        setData({
            summary: summary.data.data,
            ranking: ranking.data.data,
            problematic: problematic.data.data,
        })
    )
    .catch(() => setError('Failed to load data'));
    }, []);

    if (error) return <p>{error}</p>;
    if (!data) return <p>Loading...</p>;

    const cards = [
        ['Total Providers', data.summary.total_provider],
        ['Total Ratings', data.summary.total_ratings],
        ['Total Issues', data.summary.total_issue],
        ['Average Score', `${data.summary.average_score} / 5.0`]
    ];

    return (
        <>
        <title>Dashboard</title>
        <h1>Dashboard Overview</h1>
            <div className="grid-4">
                {cards.map(([label, value]) => (
                <div className="card metric-card" key={label}>
                    <span className="metric-title">{label}</span>
                    <span className="metric-value">{value}</span>
                </div>
                ))}
            </div>
            <div class="grid-2">
                <ProviderTable title="Top Providers Ranking" rows={data.ranking} badge='status-badge'/>
                <ProviderTable title="Problematic Providers" rows={data.problematic} badge='status-badge'/>
            </div>
        </>
    )
}