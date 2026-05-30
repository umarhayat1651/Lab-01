import { useState } from 'react';

export default function Home() {
  const [count, setCount] = useState(0);

  return (
    <div style={{ padding: '40px', textAlign: 'center' }}>
      <h2>Home Component</h2>
      
      <button 
        style={{ padding: '10px 20px', fontSize: '16px', marginTop: '20px' }}
        onClick={() => setCount((c) => c + 1)}
      >
        Count is {count}
      </button>
    </div>
  );
}