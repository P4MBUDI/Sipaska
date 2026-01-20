document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        height: 'auto',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: ''
        },

        events: '../user/kalender_data.php',

        eventDisplay: 'block',
        displayEventTime: false,

        eventDidMount: function(info) {
            info.el.style.fontSize = '12px';
            info.el.style.fontWeight = '600';
            info.el.style.textAlign = 'center';
        }
    });

    calendar.render();

    // 🔥 REALTIME UPDATE
    setInterval(() => {
        calendar.refetchEvents();
    }, 3000);
});