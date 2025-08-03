import React from 'react';
import { Box, Typography, Card, CardContent, Grid, List, ListItem, ListItemText } from '@mui/material';

function DoctorDashboard() {
  return (
    <Box p={4}>
      <Typography variant="h5" mb={2}>Doctor Dashboard</Typography>
      <Grid container spacing={2}>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="subtitle1" mb={1}>Patient List</Typography>
              <List>
                <ListItem>
                  <ListItemText primary="John Doe" secondary="Upcoming: Aug 10, 2025" />
                </ListItem>
                <ListItem>
                  <ListItemText primary="Jane Smith" secondary="Upcoming: Aug 12, 2025" />
                </ListItem>
              </List>
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="subtitle1" mb={1}>Appointments Calendar</Typography>
              <Typography color="text.secondary">[Calendar Component Placeholder]</Typography>
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  );
}

export default DoctorDashboard;
