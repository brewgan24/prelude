import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import menuBook from './menu-book';
import { loadModelViewer } from './model-viewer';

Alpine.data('menuBook', menuBook);

function loadDetailViewer() {
    const viewer = document.querySelector('[data-detail-model-viewer]');
    if (!viewer) return;

    loadModelViewer().catch(() => viewer.dispatchEvent(new CustomEvent('error')));
}

document.addEventListener('livewire:navigated', loadDetailViewer);
loadDetailViewer();
Livewire.start();
