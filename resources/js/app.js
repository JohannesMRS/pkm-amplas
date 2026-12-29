import Alpine from 'alpinejs';
import addressMap from './address-map';
import orderForm from './order-form';
import './submit-guard';
import selectMenu from './select-menu';
import weighForm from './weigh-form';

window.Alpine = Alpine;

Alpine.data('addressMap', addressMap);
Alpine.data('orderForm', orderForm);
Alpine.data('selectMenu', selectMenu);
Alpine.data('weighForm', weighForm);

Alpine.start();
