import React from 'react';
import { Box, Typography, Card, CardContent, TextField, Button, MenuItem } from '@mui/material';

function AppointmentBooking() {
  return (
    <Box p={4} maxWidth={500} mx="auto">
      <Card>
        <CardContent>
          <Typography variant="h5" mb={2}>Book an Appointment</Typography>
          <form>
            <TextField label="Doctor" select fullWidth margin="normal" required>
              <MenuItem value="dr-smith">Dr. Smith</MenuItem>
              <MenuItem value="dr-lee">Dr. Lee</MenuItem>
            </TextField>
            <TextField label="Date" type="date" fullWidth margin="normal" InputLabelProps={{ shrink: true }} required />
            <TextField label="Time" type="time" fullWidth margin="normal" InputLabelProps={{ shrink: true }} required />
            <TextField label="Reason for Visit" fullWidth margin="normal" required />
            <Button variant="contained" color="primary" fullWidth sx={{ mt: 2 }}>Book Appointment</Button>
          </form>
        </CardContent>
      </Card>
    </Box>
  );
}

export default AppointmentBooking;
