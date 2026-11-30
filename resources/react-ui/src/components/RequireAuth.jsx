import React from 'react';
import { Navigate } from 'react-router-dom';
import { getToken, getUser } from '../api/auth';

// Client-side guard for UX only; the API enforces access on every request.
function RequireAuth({ roles, children }) {
  const user = getUser();

  if (!getToken() || !user) {
    return <Navigate to="/" replace />;
  }

  if (roles && !roles.includes(user.role)) {
    return <Navigate to="/" replace />;
  }

  return children;
}

export default RequireAuth;
