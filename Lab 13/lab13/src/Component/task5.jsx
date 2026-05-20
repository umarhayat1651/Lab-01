import React, { useReducer } from 'react';

// 1. Define the initial state
const initialState = { count: 0 };

// 2. Define the reducer function
// This function takes the current state and an action, and returns the NEW state
function counterReducer(state, action) {
  switch (action.type) {
    case 'increment':
      return { count: state.count + 1 };
    case 'decrement':
      return { count: state.count - 1 };
    case 'reset':
      return { count: 0 };
    default:
      // Always have a default case to return the current state if the action is unrecognized
      return state;
  }
}

function Counter() {
  // 3. Initialize useReducer
  // 'state' holds the current data (e.g., state.count)
  // 'dispatch' is the function we use to send actions to the reducer
  const [state, dispatch] = useReducer(counterReducer, initialState);

  return (
    <div style={{ textAlign: 'center', marginTop: '40px', fontFamily: 'sans-serif' }}>
      <h2>useReducer Counter</h2>
      
      {/* Display the current state */}
      <p style={{ fontSize: '24px', fontWeight: 'bold' }}>
        Count: {state.count}
      </p>
      
      {/* 4. Dispatch actions when buttons are clicked */}
      <div style={{ gap: '10px', display: 'flex', justifyContent: 'center' }}>
        <button 
          onClick={() => dispatch({ type: 'decrement' })}
          style={{ padding: '8px 16px', cursor: 'pointer' }}
        >
          Decrement
        </button>
        
        <button 
          onClick={() => dispatch({ type: 'reset' })}
          style={{ padding: '8px 16px', cursor: 'pointer' }}
        >
          Reset
        </button>
        
        <button 
          onClick={() => dispatch({ type: 'increment' })}
          style={{ padding: '8px 16px', cursor: 'pointer' }}
        >
          Increment
        </button>
      </div>
    </div>
  );
}

export default Counter;