import { Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm.js';

if (document.body.hasAttribute('data-account-layout')) {
    await import('./bootstrap');
}

Livewire.start();
