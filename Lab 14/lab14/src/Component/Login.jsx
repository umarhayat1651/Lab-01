import { useNavigate } from 'react-router-dom';

export default function Login() {
  // Initialize the navigate function
  const navigate = useNavigate();

  const handleLogin = (e) => {
    e.preventDefault(); // Prevents the browser from refreshing the page
    
    // In a real app, you would verify the password here.
    // For this lab, we just redirect immediately on submit:
    navigate('/dashboard'); 
  };

  return (
    <div style={{ padding: '20px', textAlign: 'center' }}>
      <h2>Login Page</h2>
      
      <form onSubmit={handleLogin} style={{ display: 'inline-block', textAlign: 'left', border: '1px solid #ccc', padding: '20px' }}>
        <div style={{ marginBottom: '10px' }}>
          <label>Username: </label>
          <input type="text" required />
        </div>
        <div style={{ marginBottom: '15px' }}>
          <label>Password: </label>
          <input type="password" required />
        </div>
        <button type="submit" style={{ padding: '5px 15px' }}>Log In</button>
      </form>
    </div>
  );
}