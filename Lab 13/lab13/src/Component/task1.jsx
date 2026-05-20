import React, { useState } from 'react';

function Counter() {
  // 1. Initialize state
  // 'count' holds the current number (starts at 0)
  // 'setCount' is the function we call to update 'count'
  const [count, setCount] = useState(0);

  // 2. Define event handler functions (optional but good for clean code)
  const handleIncrement = () => {
    setCount(count + 1);
  };

  const handleDecrement = () => {
    setCount(count - 1);
  };

  // 3. Render the UI
  return (
    <div style={{ textAlign: 'center', marginTop: '50px' }}>
      <h2>Counter: {count}</h2>
      
      {/* Attach the event handlers to the onClick events */}
      <button onClick={handleIncrement} style={{ marginRight: '10px' }}>
        Increment
      </button>
      
      <button onClick={handleDecrement}>
        Decrement
      </button>
    </div>
  );
}

export default Counter;