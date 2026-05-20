import React, { useRef, useEffect } from 'react';

export default function Task6() {
  // 1. Create a reference to hold the input element.
  // We initialize it as 'null' because the element doesn't exist until React renders it.
  const inputRef = useRef(null);

  // 2. Use useEffect to trigger the focus action AFTER the component loads
  useEffect(() => {
    // .current points to the actual physical <input> tag in the browser
    if (inputRef.current) {
      inputRef.current.focus();
    }
  }, []); // The empty array ensures this only happens exactly once on load

  return (
    <div style={{ padding: '20px', marginTop: '40px', borderTop: '2px solid #ccc' }}>
      <h3>Task 6: useRef Auto-Focus</h3>
      
      <form onSubmit={(e) => e.preventDefault()}>
        <label style={{ marginRight: '10px' }}>
          Enter your name:
        </label>
        
        {/* 3. Attach the ref to this specific input field */}
        <input 
          type="text" 
          ref={inputRef} 
          placeholder="I focus automatically!" 
          style={{ padding: '5px' }}
        />
        
        <button type="submit" style={{ marginLeft: '10px', padding: '5px 10px' }}>
          Submit
        </button>
      </form>
    </div>
  );
}