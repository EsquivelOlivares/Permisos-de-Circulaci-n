import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:3000/api', // URL de nuestra API de Node
  headers: {
    'Content-Type': 'application/json',
  },
});

export default api;