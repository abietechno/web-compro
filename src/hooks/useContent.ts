import { useState, useEffect } from 'react';

const API_URL = '/bintanglima/backend/api/index.php';

export function useContent(language: 'id' | 'en') {
    const [data, setData] = useState<any>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);

    useEffect(() => {
        setLoading(true);
        fetch(`${API_URL}?path=content&lang=${language}`)
            .then(res => {
                if (!res.ok) throw new Error('Failed to fetch content');
                return res.json();
            })
            .then(json => {
                setData(json);
                setLoading(false);
            })
            .catch(err => {
                setError(err.message);
                setLoading(false);
            });
    }, [language]);

    return { data, loading, error };
}
