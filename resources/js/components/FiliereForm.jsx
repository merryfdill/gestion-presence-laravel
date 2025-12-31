import React, { useState } from 'react';
import axios from 'axios';

function FiliereForm({ onFiliereAdded }) {
    const [name, setName] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault();
        axios.post('/api/filieres', { name })
            .then(response => {
                setName('');
                onFiliereAdded(response.data);
            })
            .catch(error => {
                console.error('There was an error creating the filiere!', error);
            });
    };

    return (
        <form onSubmit={handleSubmit} className="mb-5">
            <div className="mb-4">
                <label htmlFor="name" className="block text-gray-700 text-sm font-bold mb-2">Nom de la Filiere</label>
                <input
                    type="text"
                    id="name"
                    value={name}
                    onChange={(e) => setName(e.target.value)}
                    className="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    required
                />
            </div>
            <button type="submit" className="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Ajouter Filiere
            </button>
        </form>
    );
}

export default FiliereForm;