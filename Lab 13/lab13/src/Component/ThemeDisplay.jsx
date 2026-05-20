import React, { useContext } from 'react';
// Import the specific Context from Task4
import { ThemeContext } from './task4';

export default function ThemeDisplay() {
  // 1. Tune into the context and grab just the 'theme' string
  const { theme } = useContext(ThemeContext);

  // 2. Apply minimal styling based on that string
  const themeStyles = {
    backgroundColor: theme === 'light' ? 'white' : 'black',
    color: theme === 'light' ? 'black' : 'white',
  }; 

  return (
    <div style={themeStyles}>
      <h2 style={{color: 'inherit'}}>Current Theme: {theme}</h2>
      <p>This component is in a completely separate file!</p>
    </div>
  );
}