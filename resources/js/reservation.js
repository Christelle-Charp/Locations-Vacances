// resources/js/reservation.js
import Litepicker from 'litepicker';
import 'litepicker/dist/css/litepicker.css';


let picker;


document.addEventListener('DOMContentLoaded', function () {
    const reservedRanges = window.reservedDates;
    console.log('Dates réservées :', reservedRanges);

    // Génère toutes les dates réservées (inclut début et fin)
    const reservedDates = reservedRanges.flatMap(range => {
        const start = new Date(range.start);
        const end = new Date(range.end);
        const dates = [];

        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
            dates.push(formatDateLocal(new Date(d)));
        }

        return dates;
    });

    window.__reservedRanges = reservedRanges;
    window.__reservedDates = reservedDates;

    picker = new Litepicker({
        element: document.getElementById('calendar'),
        inlineMode: true,
        numberOfMonths: 2,
        numberOfColumns: 2,
        singleMode: true,
        allowRepick: false,
        autoApply: false,
        showTooltip: false,
        footer: false,
        setup: (picker) => {
            picker.on('render', applyReservedStyles);
        }
    });
});

// Écouteur Livewire pour mise à jour dynamique
window.Livewire.hook('message.processed', (message, component)=>{
    if (message?.response?.effects?.dispatch){
        message.response.effects.dispatch.forEach((event)=>{
            if(event['browser-event'] === 'reservationCreated'){
                const data = event.data;
                // Ajoute la nouvelle réservation au tableau global
                window.reservedDates = [
                    ...window.reservedDates,
                    { start: data.start_date, end: data.end_date }
                ];

                console.log('Réservation ajoutée:', data);

                // Reconstruit les plages réservées et les dates individuellement
                const reservedRanges = window.reservedDates;

                const reservedDates = reservedRanges.flatMap(range => {
                    const start = new Date(range.start);
                    const end = new Date(range.end);
                    const dates = [];

                    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
                        dates.push(formatDateLocal(new Date(d)));
                    }

                    return dates;
                });

                window.__reservedRanges = reservedRanges;
                window.__reservedDates = reservedDates;

                // Rafraîchit le calendrier avec les nouvelles dates
                if (picker) {
                    picker.setOptions({
                        disallowDates: reservedDates
                    });

                    // Forcer le render pour appliquer les nouvelles classes CSS aussi
                    picker.render();
                    requestAnimationFrame(() => {
                        applyReservedStyles();
                    });
                    
                }

                console.log('Réservation ajoutée :', data);
                console.log('Nouvelles dates réservées :', reservedDates);
            }
        })
    }
})


function formatDateLocal(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function applyReservedStyles() {
    const reservedDates = window.__reservedDates || [];
    const reservedRanges = window.__reservedRanges || [];

    const cells = document.querySelectorAll('.day-item');
    cells.forEach(cell => {
        const timestamp = cell.dataset.time;
        const isoDate = formatDateLocal(new Date(parseInt(timestamp)));

        // Supprime les anciennes classes
        cell.classList.remove('reserved-day', 'available-day', 'half-left', 'half-right');
        cell.style.pointerEvents = 'none';
        cell.style.cursor = 'default';

        if (reservedDates.includes(isoDate)) {
            cell.classList.add('reserved-day');
        } else {
            cell.classList.add('available-day');
        }

        // Ajout des demi-journées visuelles
        reservedRanges.forEach(range => {
            const start = new Date(range.start).toISOString().split('T')[0];
            const end = new Date(range.end).toISOString().split('T')[0];

            if (isoDate === start) {
                cell.classList.add('half-left');
            }
            if (isoDate === end) {
                cell.classList.add('half-right');
            }
        });
    });
}


