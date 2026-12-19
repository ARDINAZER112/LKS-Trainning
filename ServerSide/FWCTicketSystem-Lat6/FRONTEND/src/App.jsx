import { Route, Routes } from "react-router-dom";
import Layout from "./components/Layout.jsx";
import ProtectedRoute from "./components/ProtectedRoute.jsx";
import FixtureList from "./pages/FixtureList.jsx";
import FixtureDetail from "./pages/FixtureDetail.jsx";
import Login from "./pages/Login.jsx";
import Register from "./pages/Register.jsx";
import BookTicket from "./pages/BookTicket.jsx";
import MyBookings from "./pages/MyBookings.jsx";
import BookingDetail from "./pages/BookingDetail.jsx";

export default function App() {
  return (
    <Routes>
      <Route element={<Layout />}>
        {/* public */}
        <Route path="/" element={<FixtureList />} />
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/fixture/:fixtureId" element={<FixtureDetail />} />

        {/* butuh login */}
        <Route element={<ProtectedRoute />}>
          <Route path="/fixture/:fixtureId/book" element={<BookTicket />} />
          <Route path="/my-bookings" element={<MyBookings />} />
          <Route path="/my-bookings/:bookingId" element={<BookingDetail />} />
        </Route>

        <Route path="*" element={<p className="text-center text-ink/60">Page not found</p>} />
      </Route>
    </Routes>
  );
}
