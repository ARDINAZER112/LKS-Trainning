import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api from '../api';

export default function Providers(){
    const [providers, setProviders] = useState([]);

    useEffect(() => {
        api.get('/providers').then((res) => setProviders(res.data.data));
    }, []);

    async function remove(id) {
        if (!window.confirm('Delete this provider?')) return;
        await api.delete(`/providers/${id}`);
        setProviders(providers.filter((p) => p.id !== id));
    }

    return (
        <>
            <title>Provider</title>
        </>
    )
}