import './bootstrap';
import Alpine from 'alpinejs'
import Intersect from '@alpinejs/intersect'
import JsBarcode from "jsbarcode";
import flatpickr from "flatpickr";
import "flatpickr/dist/flatpickr.min.css";

Alpine.plugin(Intersect)
Alpine.start()

window.Alpine = Alpine

// เรียกใช้กับ input
flatpickr("#plan_time", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i:S",
    time_24hr: true,
});

flatpickr("#plan_start", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i:S",
    time_24hr: true,
});
