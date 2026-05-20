import { useState } from 'react'
import reactLogo from './assets/react.svg'
import viteLogo from './assets/vite.svg'
import heroImg from './assets/hero.png'
import './App.css'
// import Counter from './Component/task1' 
import ToggleComponent from './Component/task2'
import DocumentTitleUpdater from './Component/task3'
import Task4 from './Component/task4'
import Counter from './Component/task5'
import Task6 from './Component/task6';

function App() {
  const [count, setCount] = useState(0)

  return (
    <>
      {/* Task 1
      <Counter /> */}

      {/* Task 2 
      <ToggleComponent /> */}

      {/* Task 3
      <DocumentTitleUpdater /> */}

      {/* Task 4
      <Task4 /> */}

      {/* Task 5
      <Counter /> */}

      Task 6
      <Task6 />
    </>
  )
}

export default App
