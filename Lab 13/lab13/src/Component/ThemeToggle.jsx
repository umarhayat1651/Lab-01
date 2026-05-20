import React, { useContext } from 'react';
// Import the specific Context from Task4
import { ThemeContext } from './task4';

export default function ThemeToggle() {
  // 1. Tune into the context and grab just the 'toggleTheme' function
  const { toggleTheme } = useContext(ThemeContext);

  return (
    // 2. Attach the function to the click event
    <button onClick={toggleTheme}>
      Toggle Theme
    </button>
  );
} 