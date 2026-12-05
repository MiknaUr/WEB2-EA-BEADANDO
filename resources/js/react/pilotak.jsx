import { createRoot } from 'react-dom/client';
import PilotaKezelo from './PilotaKezelo';

const elem = document.getElementById('react-pilotak');

createRoot(elem).render(<PilotaKezelo bejelentkezve={elem.dataset.bejelentkezve === '1'} />);
