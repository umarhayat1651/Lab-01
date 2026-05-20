import React, { useState, createContext } from 'react';
// Import the child components
import ThemeDisplay from './ThemeDisplay';
import ThemeToggle from './ThemeToggle';

// 1. Create and EXPORT the Context so other files can import it
export const ThemeContext = createContext();

export default function Task4() {
  const [theme, setTheme] = useState('light');

  const toggleTheme = () => {
    setTheme((prevTheme) => (prevTheme === 'light' ? 'dark' : 'light'));
  };

  return (
    // 2. Wrap the children in the Provider
    <ThemeContext.Provider value={{ theme, toggleTheme }}>
      <div>
        <h3>Task 4: Theme Context (Multi-File)</h3>
        <ThemeDisplay /> 
        <ThemeToggle />
      </div>
    </ThemeContext.Provider>
  );
}
