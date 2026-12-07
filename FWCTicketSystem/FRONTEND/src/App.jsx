import { Navigate, Route, Routes } from "react-router-dom";
import Layout from "./components/Layout.jsx";
import Protected from "./components/Protected.jsx";
import FixtureList from "./pages/FixtureList.jsx";
import FixtureDetail from "./pages/FixtureDetail.jsx";
import BookTicket from "./pages/BookTicket.jsx";
import BookingDetail from "./pages/BookingDetail.jsx";
import MyBookings from "./pages/MyBookings.jsx";
import Login from "./pages/Login.jsx";
import Register from "./pages/Register.jsx";

export default function App() {
  return (
    <Routes>
      <Route element={<Layout />}>
        <Route path="/" element={<FixtureList />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/fixture/:fixtureId" element={<FixtureDetail />} />
        <Route path="/fixture/:fixtureId/book" element={<Protected><BookTicket /></Protected>} />
        <Route path="/my-bookings" element={<Protected><MyBookings /></Protected>} />
        <Route path="/my-bookings/:bookingId" element={<Protected><BookingDetail /></Protected>} />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Route>
    </Routes>
  );
}
