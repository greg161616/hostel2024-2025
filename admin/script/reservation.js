
function get_room_reservation()
{
let xhr = new XMLHttpRequest();
xhr.open("POST","ajax/reservation.php",true);
xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

xhr.onload =function(){
  document.getElementById('room_reservation-data').innerHTML = this.responseText;
  
}

xhr.send('get_room_reservation');
}

window.onload =function(){
get_room_reservation();

}
