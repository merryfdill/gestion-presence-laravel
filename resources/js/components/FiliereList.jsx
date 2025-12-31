import React, { useState, useEffect } from 'react';
import axios from 'axios';
import FiliereForm from './FiliereForm';

function FiliereList() {
    const [filieres, setFilieres] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    const addFiliere = (filiere) => {
        setFilieres([...filieres, filiere.data]);
    };

    useEffect(() => {
        axios.get('/api/filieres')
            .then(response => {
                setFilieres(response.data.data);
                setLoading(false);
            })
            .catch(error => {
                console.error('There was an error fetching the filieres!', error);
                setError('There was an error fetching the filieres!');
                setLoading(false);
            });
    }, []);

    if (loading) {
        return <div>Loading...</div>;
    }

    if (error) {
        return <div>{error}</div>;
    }

    return (
        <div className="container mx-auto mt-10">
            <h1 className="text-2xl font-bold mb-5">Liste des Filieres</h1>
            <FiliereForm onFiliereAdded={addFiliere} />
            <ul className="list-disc pl-5">
                {filieres.map(filiere => (
                    <li key={filiere.id} className="mb-2">{filiere.nom}</li>
                ))}
            </ul>
        </div>
    );
}

export default FiliereList;