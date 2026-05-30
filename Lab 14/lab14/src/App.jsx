import { BrowserRouter, Routes, Route, Link } from 'react-router-dom';

import Home from './Component/Home';
import About from './Component/About';
import Contact from './Component/Contact';
import Product from './Component/Product';
// 1. Import the new components
import Login from './Component/Login';
import Dashboard from './Component/Dashboard';

function App() {
  return (
    <BrowserRouter>
      {/* Navigation Bar */}
      <nav style={{ 
        padding: '20px', 
        backgroundColor: '#1a1a1a', 
        display: 'flex', 
        justifyContent: 'center', 
        gap: '20px',
        borderBottom: '1px solid #333'
      }}>
        <Link to="/" style={{ color: '#fff', textDecoration: 'none' }}>Home</Link>
        <Link to="/about" style={{ color: '#fff', textDecoration: 'none' }}>About</Link>
        <Link to="/contact" style={{ color: '#fff', textDecoration: 'none' }}>Contact</Link>
        <Link to="/product/1" style={{ color: '#aaa', textDecoration: 'none' }}>Product 1</Link>
        
        {/* 2. Add the Login link to the nav */}
        <Link to="/login" style={{ color: '#4ade80', textDecoration: 'none', fontWeight: 'bold' }}>Login</Link>
      </nav>

      {/* Page Content */}
      <div style={{ padding: '20px' }}>
        <Routes>
          <Route path="/" element={<Home />} />
          <Route path="/about" element={<About />} />
          <Route path="/contact" element={<Contact />} />
          <Route path="/product/:productId" element={<Product />} />
          
          {/* 3. Add the routes for Login and Dashboard */}
          <Route path="/login" element={<Login />} />
          <Route path="/dashboard" element={<Dashboard />} />
        </Routes>
      </div>
    </BrowserRouter>
  );
}

export default App;