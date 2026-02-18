<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible " content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/link.php'); ?>
  <title> <?php echo $settings_r['site_title'] ?> Banquet</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
    background:rgb(214, 80, 80);
    border: 1px solid #fecaca;
}

.room-reservation-highlight {
    background:rgb(166, 192, 223);
    border: 1px solid #dbeafe;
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

#time-container {
            background: #dc2626;
            padding: 10px;
            color: white;
            text-align: center;
            border-radius: 5px;
            margin-top: 10px;
        }



    </style>




<body class="bg-light">

  <?php require('inc/header.php'); ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">Calendar</h2>
    
       <p class="text-center mt-3">
       Stay organized and up-to-date with our real-time calendar, designed to make booking 
       and scheduling a breeze. Our interactive calendar displays available dates, room 
       schedules, and important events in real-time, ensuring you never miss out on booking 
       your desired room. With just a glance, you can check room availability, view upcoming
        reservations, and get all the necessary information about your stay. This user-friendly
         feature makes planning your visit simple and efficient, allowing you to manage your schedule with ease
       </p>
           
    <div class="calendar-container">
    <div class="calendar">
        <div class="header">
            <button id="prevMonth">&lt;</button>
            <h1 id="monthYear">January 2025</h1>
            <button id="nextMonth">&gt;</button>
            <div id="time-container" >
                <span id="time"></span>
            </div>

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


<script>
const calendarGrid = document.getElementById('calendarGrid');
const monthYear = document.getElementById('monthYear');
const time = document.getElementById('time');
const eventList = document.getElementById('eventList');
const prevMonthBtn = document.getElementById('prevMonth');
const nextMonthBtn = document.getElementById('nextMonth');

let currentDate = new Date();
let userId = <?php echo $_SESSION['uId']; ?>;

const today = new Date();

function renderCalendar(reservations = [], roomReservations = []) {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();

    monthYear.textContent = currentDate.toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
    calendarGrid.innerHTML = '';

    for (let i = 0; i < firstDay; i++) {
        calendarGrid.appendChild(document.createElement('div'));
    }

    for (let day = 1; day <= lastDate; day++) {
        const date = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dayElement = document.createElement('div');
        dayElement.classList.add('day');
        dayElement.innerHTML = `<span>${day}</span>`;

        const isReserved = checkDateForReservations(date, reservations);
        const isRoomReserved = checkDateForRoomReservations(date, roomReservations);
        
        const isToday = today.getDate() === day && today.getMonth() === month && today.getFullYear() === year;

        if (isReserved) dayElement.classList.add('reservation-highlight'); // Function room reservation
        if (isRoomReserved) dayElement.classList.add('room-reservation-highlight'); // Guest room reservation
        if (isToday) dayElement.classList.add('current-day');

        dayElement.addEventListener('click', () => showEvents(date, reservations, roomReservations));
        calendarGrid.appendChild(dayElement);


        
    }
}


function showEvents(date, reservations, roomReservations) {
    eventList.innerHTML = '';
    eventList.style.overflowY = 'auto';

    const reservationsForDate = reservations.filter(reservation => reservation.doe === date && reservation.status === 'Approved');
    const roomReservationsForDate = roomReservations.filter(reservation => reservation.arrival_date === date && reservation.status === 'Approved');


    if (reservationsForDate.length > 0 || roomReservationsForDate.length > 0) {
        reservationsForDate.forEach(reservation => {
            eventList.appendChild(createEventItem(reservation, '📅', '📌'));
        });
        roomReservationsForDate.forEach(roomReservation => {
            eventList.appendChild(createEventItem(roomReservation, '🏨', '🔑'));
        });
    } else {
        eventList.innerHTML = '<p>No events for this day</p>';
    }
}

function createEventItem(eventData, iconType, iconTime) {
    const eventItem = document.createElement('div');
    eventItem.classList.add('event-item');

    if (eventData.event_name) {
        eventItem.innerHTML = `
            <h4>${iconType} ${eventData.booking_no}</h4>
            <p><strong>🏢 Room:</strong> ${eventData.room_type}</p>
            <p><strong>${iconType} Date of Event:</strong> ${eventData.doe}</p>
            <p><strong>${iconTime} Time:</strong> ${formatTime(eventData.toe)} - ${formatTime(eventData.end_of_event)}</p>
            <p><strong>🎉 Event:</strong> ${eventData.event_name}</p>
        `;
    } else {
        eventItem.innerHTML = `
            <h4>${iconType} ${eventData.booking_no}</h4>
            <p><strong>🏢 Room:</strong> ${eventData.room_type}</p>
            <p><strong>📅 Arrival:</strong> ${eventData.arrival_date}</p>
            <p><strong>🕒 Check-in:</strong>  ${formatTime(eventData.checkin_time)}</p>
            <p><strong>📅 Departure:</strong> ${eventData.departure_date}</p>
            <p><strong>🕒 Check-out:</strong>  ${formatTime(eventData.checkout_time)}</p>
        `;
    }
    return eventItem;
}

function formatTime(timeStr) {
    const [hours, minutes] = timeStr.split(':');
    const ampm = parseInt(hours) >= 12 ? 'PM' : 'AM';
    const formattedHours = (parseInt(hours) % 12) || 12;
    return `${formattedHours}:${minutes} ${ampm}`;
}

function updateTime() {
    const now = new Date();
    time.textContent = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}

function changeMonth(offset) {
    currentDate.setMonth(currentDate.getMonth() + offset);
    fetchReservationsAndRoomReservations(currentDate.getFullYear(), currentDate.getMonth() + 1);
}

prevMonthBtn.addEventListener('click', () => changeMonth(-1));
nextMonthBtn.addEventListener('click', () => changeMonth(1));

function fetchReservationsAndRoomReservations(year, month) {
    $.ajax({
        url: 'fetch_reservations.php',
        type: 'POST',
        data: { userId: userId, year: year, month: month },
        success: function(response) {
            const data = JSON.parse(response);
            renderCalendar(data.reservations, data.roomReservations);
        },
        error: function(error) {
            console.error("Error fetching reservations:", error);
            renderCalendar();
        }
    });
}

function checkDateForReservations(date, reservations) {
    return reservations.some(reservation => reservation.doe === date && reservation.status === 'Approved');
}

function checkDateForRoomReservations(date, roomReservations) {
    return roomReservations.some(roomReservation => roomReservation.arrival_date === date && roomReservation.status === 'Approved');

}

fetchReservationsAndRoomReservations(currentDate.getFullYear(), currentDate.getMonth() + 1);
updateTime();
setInterval(updateTime, 1000);


</script>





  <?php require('inc/footer.php'); ?>

</body>
</html>
