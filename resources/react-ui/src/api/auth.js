import axios from 'axios';

export async function login(email, password) {
  return axios.post('http://localhost:8000/api/login', { email, password });
}
