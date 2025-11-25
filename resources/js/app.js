import './bootstrap';
import toastHandler from './toast';

import Alpine from 'alpinejs';

window.toastHandler = toastHandler;
window.Alpine = Alpine;

Alpine.start();
