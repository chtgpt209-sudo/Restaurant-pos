import './bootstrap';
import 'flowbite';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

window.Alpine = Alpine;
Alpine.plugin(focus);
Alpine.start();

// WebSocket connection for realtime updates
Echo.channel('kitchen')
    .listen('OrderStatusUpdated', (e) => {
        // Play sound for new orders
        if (e.order.status === 'new') {
            playOrderSound();
        }
        updateOrderDisplay(e.order);
    });

function playOrderSound() {
    const audio = new Audio('/sounds/order-alert.mp3');
    audio.play().catch(e => console.log('Audio play failed:', e));
}

function updateOrderDisplay(order) {
    // This will be implemented in Task 9
    console.log('Order updated:', order);
}