import Alpine from 'alpinejs';
import addressMap from './address-map';
import orderForm from './order-form';
import priceNote from './price-note';
import './submit-guard';
import selectMenu from './select-menu';
import weighForm from './weigh-form';

window.Alpine = Alpine;

Alpine.data('addressMap', addressMap);
Alpine.data('orderForm', orderForm);
Alpine.data('priceNote', priceNote);
Alpine.data('selectMenu', selectMenu);
Alpine.data('weighForm', weighForm);

Alpine.start();

if (document.querySelector('#pita-kain')) {
    import('./landing');
}
