
import React from 'react';
import { Box, Typography, Card, CardContent, Grid, Avatar, List, ListItem, ListItemText } from '@mui/material';
import Header from '../components/Header.jsx';
import Sidebar from '../components/Sidebar.jsx';

function PatientDashboard() {
  // Example user object for header/avatar
  const user = { name: 'John Doe' };

  const handleNavigate = (path) => {
    // Implement navigation logic (e.g., react-router)
    window.location.href = path;
  };

  return (
    <Box sx={{ display: 'flex', minHeight: '100vh', bgcolor: 'grey.100' }}>
      <Sidebar onNavigate={handleNavigate} />
      <Box sx={{ flexGrow: 1 }}>
        <Header user={user} />
        <Box p={4}>
          <Typography variant="h5" mb={2}>Patient Dashboard</Typography>
          <Grid container spacing={2}>
            <Grid item xs={12} md={4}>
              <Card>
                <CardContent>
                  <Avatar sx={{ width: 56, height: 56, mb: 2 }} />
                  <Typography variant="h6">John Doe</Typography>
                  <Typography color="text.secondary">Patient</Typography>
                </CardContent>
              </Card>
            </Grid>
            <Grid item xs={12} md={8}>
              <Card>
                <CardContent>
                  <Typography variant="subtitle1" mb={1}>Upcoming Appointments</Typography>
                  <List>
                    <ListItem>
                      <ListItemText primary="Aug 10, 2025 - Dr. Smith" secondary="General Checkup" />
                    </ListItem>
                    <ListItem>
                      <ListItemText primary="Aug 20, 2025 - Dr. Lee" secondary="Dental Cleaning" />
                    </ListItem>
                  </List>
                </CardContent>
              </Card>
            </Grid>
          </Grid>
        </Box>
      </Box>
    </Box>
  );
}

export default PatientDashboard;
