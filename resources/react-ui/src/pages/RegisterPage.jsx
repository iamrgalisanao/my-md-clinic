import React from 'react';
import { Container, Box, Typography, TextField, Button, MenuItem, Checkbox, FormControlLabel } from '@mui/material';

function RegisterPage() {
  return (
    <Container maxWidth="xs">
      <Box mt={8} p={4} bgcolor="white" borderRadius={2} boxShadow={3}>
        <Typography variant="h4" mb={3} fontWeight="bold">Register</Typography>
        <form>
          <TextField label="Name" fullWidth margin="normal" required />
          <TextField label="Email" type="email" fullWidth margin="normal" required />
          <TextField label="Password" type="password" fullWidth margin="normal" required />
          <TextField label="Role" select fullWidth margin="normal" required>
            <MenuItem value="admin">Admin</MenuItem>
            <MenuItem value="doctor">Doctor</MenuItem>
            <MenuItem value="nurse">Nurse</MenuItem>
            <MenuItem value="receptionist">Receptionist</MenuItem>
          </TextField>
          <FormControlLabel control={<Checkbox />} label="I agree to the terms and conditions" />
          <Button variant="contained" color="primary" fullWidth sx={{ mt: 2 }}>Register</Button>
        </form>
      </Box>
    </Container>
  );
}

export default RegisterPage;
