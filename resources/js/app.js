import Alpine from 'alpinejs';
import addressMap from './address-map';
import orderForm from './order-form';
import './submit-guard';

window.Alpine = Alpine;

Alpine.data('addressMap', addressMap);
Alpine.data('orderForm', orderForm);

Alpine.start();
