
import React, { useState } from 'react';
import { Container, Box, Typography, TextField, Button, Link, Alert } from '@mui/material';
import Header from '../components/Header.jsx';
import { useNavigate } from 'react-router-dom';
import { login, homePathFor } from '../api/auth';

function LoginPage() {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError('');
    try {
      const user = await login(email, password);
      navigate(homePathFor(user), { replace: true });
    } catch (err) {
      const status = err.response?.status;
      if (status === 429) {
        setError('Too many failed attempts. Please try again in 15 minutes.');
      } else if (status === 403) {
        setError('Please verify your email address before signing in.');
      } else if (status === 422) {
        setError('Invalid email or password.');
      } else {
        setError('Unable to reach the server. Please try again.');
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <Box sx={{ bgcolor: 'grey.100', minHeight: '100vh' }}>
      <Header />
      <Container maxWidth="xs">
        <Box mt={10} p={4} bgcolor="white" borderRadius={2} boxShadow={3}>
          <Typography variant="h4" mb={3} fontWeight="bold">Login</Typography>
          {error && <Alert severity="error" sx={{ mb: 2 }}>{error}</Alert>}
          <form onSubmit={handleSubmit}>
            <TextField label="Email" type="email" fullWidth margin="normal" required value={email} onChange={e => setEmail(e.target.value)} />
            <TextField label="Password" type="password" fullWidth margin="normal" required value={password} onChange={e => setPassword(e.target.value)} />
            <Button variant="contained" color="primary" fullWidth sx={{ mt: 2 }} type="submit" disabled={loading}>
              {loading ? 'Logging in...' : 'Login'}
            </Button>
            <Box mt={2} textAlign="center">
              <Link href="#">Forgot password?</Link>
            </Box>
          </form>
        </Box>
      </Container>
    </Box>
  );
}

export default LoginPage;
