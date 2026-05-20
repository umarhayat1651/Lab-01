import React, { useState } from 'react';

function ToggleComponent() {
  // 1. Initialize state with a boolean (false means hidden by default)
  const [isVisible, setIsVisible] = useState(false);

  // 2. Event handler to flip the state
  const handleToggle = () => {
    // The '!' (logical NOT) operator flips true to false, and false to true
    setIsVisible(!isVisible);
  };

  // 3. Render the UI
  return (
    <div style={{ margin: '20px' }}>
      <button onClick={handleToggle}>
        Toggle
      </button>
      
      {/* Conditional Rendering: The paragraph only exists in the DOM if isVisible is true */}
      {isVisible ? (
        <p style={{ marginTop: '10px', padding: '10px', border: '1px solid #ccc' }}>
          This is the toggled text! It appears and disappears when you click the button.
        </p>
      ) :
        <p></p>}
    </div>
  );
}

export default ToggleComponent;