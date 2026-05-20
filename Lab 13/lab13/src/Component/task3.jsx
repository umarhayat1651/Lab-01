import React, { useState, useEffect } from 'react';

function DocumentTitleUpdater() {
  // 1. Initialize state for the click count
  const [count, setCount] = useState(0);

  // 2. Use useEffect to handle the side effect (updating the document title)
  useEffect(() => {
    // This code runs after the component renders AND whenever 'count' changes
    document.title = `Clicked ${count} times`;
  }, [count]); // The dependency array: tells React to only re-run this effect if 'count' changes

  // 3. Render the UI
  return (
    <div style={{ padding: '20px', fontFamily: 'sans-serif' }}>
      <h2>Document Title Updater</h2>
      <p>Current count: {count}</p>
      
      <button 
        onClick={() => setCount(count + 1)}
        style={{ padding: '8px 16px', cursor: 'pointer' }}
      >
        Increment Count
      </button>
      
      <p style={{ fontSize: '12px', color: 'gray', marginTop: '10px' }}>
        <em>Look at your browser's tab to see the title change!</em>
      </p>
    </div>
  );
}

export default DocumentTitleUpdater;