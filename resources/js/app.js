import Alpine from 'alpinejs';
import addressMap from './address-map';
import orderForm from './order-form';
import './submit-guard';
import weighForm from './weigh-form';

window.Alpine = Alpine;

Alpine.data('addressMap', addressMap);
Alpine.data('orderForm', orderForm);
Alpine.data('weighForm', weighForm);

Alpine.start();
