import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import App from './App.tsx'
import FramedNotice from './components/FramedNotice.tsx'

// Another site can load this page in a frame and trick a signed-in admin into clicking its controls.
// The API cannot tell, because those requests come from the real admin site, so the app only runs
// when it is the top window.
const isTopWindow = window.self === window.top

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    {isTopWindow ? <App /> : <FramedNotice />}
  </StrictMode>,
)
