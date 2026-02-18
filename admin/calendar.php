<?php 
   require ('inc/essentials.php');
   require ('inc/db_config.php');
   adminLogin();

 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel User Message</title>
    <?php require ('inc/link.php'); ?>
</head>

    <style>
/* Modern Calendar Styles */
* {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .calendar-container {
            display: flex;
            flex-wrap: wrap;
            width: 95%;
            max-width: 1400px;
            margin: 2rem auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .calendar {
            flex: 2;
            min-width: 60%;
            padding: 2rem;
            background: #f8f8f8;
            border-right: 1px solid rgba(0, 0, 0, 0.1);
        }

        .sidebar {
            flex: 1;
            min-width: 35%;
            padding: 2rem;
            background: white;
        }

        @media (max-width: 992px) {
            .calendar-container {
                flex-direction: column;
                width: 100%;
                border-radius: 0;
            }

            .calendar, .sidebar {
                width: 100%;
                min-width: 100%;
                padding: 1rem;
            }
        }

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f0f0f0;
}

.header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    color: #dc2626;
}

.header button {
    background: #dc2626;
    color: white;
    border: none;
    padding: 0.8rem 1.2rem;
    border-radius: 10px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.header button:hover {
    background: #b91c1c;
    transform: translateY(-2px);
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 15px;
    padding: 1rem 0;
}

.day {
    aspect-ratio: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 0.5rem;
    border-radius: 15px;
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    border: 1px solid #f0f0f0;
}

.day:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 38, 38, 0.1);
    border-color: #dc2626;
}

.day span {
    font-size: 1.1rem;
    font-weight: 500;
    color: #333;
}

.current-day {
    background: #fef2f2;
    border: 2px solid #dc2626;
    color: #dc2626;
    font-weight: bold;
}

.reservation-highlight {
    background: #fee2e2;
    border: 1px solid #fecaca;
}

.room-reservation-highlight {
    background: #eff6ff;
    border: 1px solid rgb(196, 215, 239);
}

.event-info {
    position: absolute;
    top: 5px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.7rem;
    background: #dc2626;
    color: white;
    padding: 2px 8px;
    border-radius: 20px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 90%;
}

/* Sidebar Styles */
.sidebar {
    flex: 1;
    min-width: 300px;
    max-width: 400px;
    padding: 2rem;
    background: white;
}

.sidebar h2 {
    color: #dc2626;
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    font-weight: 600;
}

.event-list {
    max-height: 600px;
    overflow-y: auto;
    padding-right: 1rem;
}

.event-item {
    background: white;
    border-radius: 12px;
    padding: 1.2rem;
    margin-bottom: 1rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #f0f0f0;
    transition: all 0.3s ease;
}

.event-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(220, 38, 38, 0.1);
    border-color: #dc2626;
}

.event-item h4 {
    color: #dc2626;
    margin-bottom: 0.8rem;
    font-size: 1.1rem;
}

.event-item p {
    color: #666;
    font-size: 0.9rem;
    margin: 0.4rem 0;
    line-height: 1.5;
}

/* Responsive Design */
@media (max-width: 768px) {
    .calendar-container {
        flex-direction: column;
        width: 100%;
        margin: 0;
        border-radius: 0;
    }

    .calendar {
        max-width: 100%;
        border-right: none;
        padding: 1rem;
    }

    .calendar-grid {
        gap: 8px;
    }

    .day {
        padding: 0.3rem;
    }

    .sidebar {
        max-width: 100%;
        padding: 1rem;
    }

    .header h1 {
        font-size: 1.4rem;
    }

    .header button {
        padding: 0.6rem 1rem;
    }
}

/* Scrollbar Styling */
.event-list::-webkit-scrollbar {
    width: 8px;
}

.event-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.event-list::-webkit-scrollbar-thumb {
    background: #dc2626;
    border-radius: 4px;
}

.event-list::-webkit-scrollbar-thumb:hover {
    background: #b91c1c;
}

.content-wrapper {
    margin-top: calc(50px + 1rem); /* 50px = taas ng header, adjust as needed */
}

 </style>

<body class="bg-ligth">
    
<?php require('inc/header.php');
?>

  <div class="container-fluid" id="main-content">
    <div class="row">

    <div class="col-lg-10 ms-auto p-5 overflow-hidden content-wrapper">
          <h3 class="mb-4" >CALENDAR</h3>


          <div class="calendar-container">
                <div class="calendar">
                <div class="header">
                <button id="prevMonth">&lt;</button>
                <h1 id="monthYear">January 2025</h1>
                <button id="nextMonth">&gt;</button>
            </div>
                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>
                <div class="sidebar">
                    <h2>Events</h2>
                    <div class="event-list" id="eventList">
                        <p>Select a day to see events</p>
                    </div>
                </div>
            </div>




          
        </div>
    </div>

    <script>
    const calendarGrid = document.getElementById('calendarGrid');
const monthYear = document.getElementById('monthYear');
const eventList = document.getElementById('eventList');
const prevMonthBtn = document.getElementById('prevMonth');
const nextMonthBtn = document.getElementById('nextMonth');

let currentDate = new Date();
let reservations = [];
let room_reservations = [];

// Fetch reservations from the server
function fetchReservations() {
    fetch('ajax/get_reservations.php')
        .then(response => response.json())
        .then(data => {
            reservations = data.reservations;
            room_reservations = data.room_reservations;
            renderCalendar();
        })
        .catch(error => console.error('Error fetching reservations:', error));
}

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const today = new Date();
    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();

    monthYear.textContent = currentDate.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long'
    });

    calendarGrid.innerHTML = '';

    // Add day headers
    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    days.forEach(day => {
        const dayHeader = document.createElement('div');
        dayHeader.className = 'day-header';
        dayHeader.textContent = day;
        calendarGrid.appendChild(dayHeader);
    });

    // Add empty cells for days before the first day of the month
    for (let i = 0; i < firstDay; i++) {
        const emptyCell = document.createElement('div');
        calendarGrid.appendChild(emptyCell);
    }

    // Add days of the month
    for (let day = 1; day <= lastDate; day++) {
        const date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dayElement = document.createElement('div');
        dayElement.classList.add('day');
        dayElement.innerHTML = `<span>${day}</span>`;

        // Highlight current day
        if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
            dayElement.classList.add('current-day');
        }

        let eventRooms = [];

        // Check reservations
        reservations.forEach(reservation => {
            const reservationDate = new Date(reservation.doe).toISOString().split('T')[0];
            if (reservationDate === date) {
                eventRooms.push(reservation.room_type);
                dayElement.classList.add('reservation-highlight');
            }
        });

        // Check room reservations
        room_reservations.forEach(roomReservation => {
            if (roomReservation.arrival_date === date) {
                eventRooms.push(roomReservation.room_type);
                dayElement.classList.add('room-reservation-highlight');
            }
        });


        // Display events info
        if (eventRooms.length > 0) {
            let displayText = eventRooms[0];
            if (eventRooms.length > 1) {
                displayText += `, +${eventRooms.length - 1}`;
            }
            dayElement.innerHTML += `<div class="event-info">${displayText}</div>`;
        }

        dayElement.addEventListener('click', () => {
            showEvents(date);
            // Add active state to clicked day
            document.querySelectorAll('.day').forEach(d => d.classList.remove('active'));
            dayElement.classList.add('active');
        });

        calendarGrid.appendChild(dayElement);
    }
}

function showEvents(date) {
    eventList.innerHTML = '';
    const MAX_EVENTS = 10;
    let eventCount = 0;

    function addEventToList(eventHTML) {
        if (eventCount < MAX_EVENTS) {
            eventList.insertAdjacentHTML('beforeend', eventHTML);
        }
        eventCount++;
    }

    // Add reservations
    reservations.forEach(reservation => {
        const reservationDate = new Date(reservation.doe).toISOString().split('T')[0];
        if (reservationDate === date) {
            const formattedTimeOfEvent = new Date(`1970-01-01T${reservation.toe}`).toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            const formattedEndOfEvent = new Date(`1970-01-01T${reservation.end_of_event}`).toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            
            const eventHTML = `
                <div class="event-item">
                    <h4>Booking #${reservation.booking_no}</h4>
                    <p><strong>${reservation.event_name}</strong></p>
                    <p>👤 ${reservation.full_name}</p>
                    <p>🎯 ${reservation.purpose}</p>
                    <p>🕒 ${formattedTimeOfEvent} - ${formattedEndOfEvent}</p>
                    <p>🏢 ${reservation.room_type}</p>
                    <p>📞 ${reservation.contact}</p>
                </div>`;
            addEventToList(eventHTML);
        }
    });

    // Add room reservations
    room_reservations.forEach(roomReservation => {
        if (roomReservation.arrival_date <= date && roomReservation.departure_date >= date) {
            const formattedCheckinTime = new Date(`1970-01-01T${roomReservation.checkin_time}`).toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            const formattedCheckoutTime = new Date(`1970-01-01T${roomReservation.checkout_time}`).toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

            const eventHTML = `
                <div class="event-item">
                    <h4>Room Booking #${roomReservation.booking_no}</h4>
                    <p>👤 ${roomReservation.principal_guest_name}</p>
                    <p>📅 Check-in: ${roomReservation.arrival_date} ${formattedCheckinTime}</p>
                    <p>📅 Check-out: ${roomReservation.departure_date} ${formattedCheckoutTime}</p>
                    <p>🏢 ${roomReservation.room_type}</p>
                    <p>📞 ${roomReservation.contact}</p>
                </div>`;
            addEventToList(eventHTML);
        }
    });

    // Show "See more" if there are more events
    if (eventCount > MAX_EVENTS) {
        eventList.insertAdjacentHTML('beforeend', `
            <button class="see-more-button" onclick="showAllEventsForDate('${date}')">
                See ${eventCount - MAX_EVENTS} more events...
            </button>
        `);
    }

    // No events message
    if (eventCount === 0) {
        eventList.innerHTML = '<p class="no-events">No events scheduled for this day</p>';
    }
}

function showAllEventsForDate(date) {
    // Implement showing all events in a modal or dedicated page
    alert(`Showing all events for ${date}`);
}

function changeMonth(offset) {
    currentDate.setMonth(currentDate.getMonth() + offset);
    renderCalendar();
}

// Event listeners
prevMonthBtn.addEventListener('click', () => changeMonth(-1));
nextMonthBtn.addEventListener('click', () => changeMonth(1));

// Initialize
fetchReservations();
</script>



    

    <?php require ('inc/script.php'); ?>


</body>
</html>