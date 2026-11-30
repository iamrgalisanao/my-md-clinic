import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import LoginPage from './pages/LoginPage';
import RegisterPage from './pages/RegisterPage';
import PatientDashboard from './pages/PatientDashboard';
import DoctorDashboard from './pages/DoctorDashboard';
import AppointmentBooking from './pages/AppointmentBooking';
import AdminPanel from './pages/AdminPanel';
import RequireAuth from './components/RequireAuth';

function App() {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<LoginPage />} />
        {/* Staff accounts are created by admins only (see routes/auth.php). */}
        <Route path="/register" element={<RequireAuth roles={['admin']}><RegisterPage /></RequireAuth>} />
        <Route path="/patient" element={<RequireAuth><PatientDashboard /></RequireAuth>} />
        <Route path="/doctor" element={<RequireAuth roles={['admin', 'doctor', 'nurse']}><DoctorDashboard /></RequireAuth>} />
        <Route path="/appointments" element={<RequireAuth><AppointmentBooking /></RequireAuth>} />
        <Route path="/admin" element={<RequireAuth roles={['admin']}><AdminPanel /></RequireAuth>} />
      </Routes>
    </Router>
  );
}

export default App;
