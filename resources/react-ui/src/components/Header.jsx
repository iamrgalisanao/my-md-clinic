import React from 'react';
import { AppBar, Toolbar, Typography, Avatar, Box } from '@mui/material';

function Header({ user }) {
  return (
    <AppBar position="static" color="default" elevation={1}>
      <Toolbar>
        <Typography variant="h6" color="primary" sx={{ flexGrow: 1 }}>
          Medical Clinic Management
        </Typography>
        {user && (
          <Box display="flex" alignItems="center">
            <Typography variant="body1" sx={{ mr: 2 }}>{user.name}</Typography>
            <Avatar>{user.name ? user.name[0] : '?'}</Avatar>
          </Box>
        )}
      </Toolbar>
    </AppBar>
  );
}

export default Header;
