import React from 'react';
import { Drawer, List, ListItem, ListItemIcon, ListItemText, Toolbar } from '@mui/material';
import DashboardIcon from '@mui/icons-material/Dashboard';
import EventIcon from '@mui/icons-material/Event';
import PersonIcon from '@mui/icons-material/Person';
import MessageIcon from '@mui/icons-material/Message';
import SettingsIcon from '@mui/icons-material/Settings';

const navItems = [
  { label: 'Dashboard', icon: <DashboardIcon />, path: '/dashboard' },
  { label: 'Appointments', icon: <EventIcon />, path: '/appointments' },
  { label: 'Profile', icon: <PersonIcon />, path: '/profile' },
  { label: 'Messages', icon: <MessageIcon />, path: '/messages' },
  { label: 'Settings', icon: <SettingsIcon />, path: '/settings' },
];

function Sidebar({ open = true, onNavigate }) {
  return (
    <Drawer variant="permanent" open={open}>
      <Toolbar />
      <List>
        {navItems.map((item) => (
          <ListItem button key={item.label} onClick={() => onNavigate(item.path)}>
            <ListItemIcon>{item.icon}</ListItemIcon>
            <ListItemText primary={item.label} />
          </ListItem>
        ))}
      </List>
    </Drawer>
  );
}

export default Sidebar;
