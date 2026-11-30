import axios from 'axios';

const TOKEN_KEY = 'clinic.token';
const USER_KEY = 'clinic.user';

// Configure with VITE_API_URL (e.g. in resources/react-ui/.env.local).
export const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api',
  headers: { Accept: 'application/json' },
});

api.interceptors.request.use((config) => {
  const token = getToken();
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      clearSession();
    }
    return Promise.reject(error);
  },
);

// sessionStorage (not localStorage) so the token does not outlive the tab.
export function getToken() {
  return sessionStorage.getItem(TOKEN_KEY);
}

export function getUser() {
  const raw = sessionStorage.getItem(USER_KEY);
  return raw ? JSON.parse(raw) : null;
}

function clearSession() {
  sessionStorage.removeItem(TOKEN_KEY);
  sessionStorage.removeItem(USER_KEY);
}

export async function login(email, password) {
  const { data } = await api.post('/login', { email, password, device_name: 'react-ui' });
  sessionStorage.setItem(TOKEN_KEY, data.token);
  sessionStorage.setItem(USER_KEY, JSON.stringify(data.user));
  return data.user;
}

export async function logout() {
  try {
    await api.post('/logout');
  } finally {
    clearSession();
  }
}

export function homePathFor(user) {
  switch (user?.role) {
    case 'admin':
      return '/admin';
    case 'doctor':
    case 'nurse':
      return '/doctor';
    default:
      return '/appointments';
  }
}
