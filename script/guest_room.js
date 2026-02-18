






////for date 
document.addEventListener('DOMContentLoaded', function() {
  // Get today's date in the format yyyy-mm-dd
  let today = new Date().toISOString().split('T')[0];

  // Set the min attribute for the arrival and departure date inputs
  document.getElementById("arrival-date").setAttribute("min", today);
  document.getElementById("departure-date").setAttribute("min", today);
});


  // For  Get the modal
var modal = document.getElementById("guidelinesModal");
var span = document.getElementsByClassName("close")[0];

// Show the modal when the page loads
window.onload = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal and go back to the previous page
span.onclick = function() {
  modal.style.display = "none";
  window.history.back(); // Go back to the previous page
}



// When the user clicks anywhere outside of the modal, close it and go back to the previous page
window.onclick = function(event) {
  if (event.target == modal) {
      modal.style.display = "none";
      window.history.back(); 
  }
}







