import axios from 'axios';
import { API_BASE, ASSETS_BASE, UPLOADS_BASE } from '../config/api';

export { API_BASE, ASSETS_BASE, UPLOADS_BASE };

const api = axios.create({
  baseURL: `${API_BASE}/`,
  headers: {
    'Content-Type': 'application/json',
  },
  timeout: 10000,
});

export default api;
