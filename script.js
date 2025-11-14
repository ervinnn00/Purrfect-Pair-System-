function validateForm() {
  const reason = document.querySelector("textarea[name='adoption_reason']").value;
  if (reason.trim().length < 10) {
    // NOTE: Changed alert to console/visual message if possible in a production app.
    // Sticking to original prompt's use of alert for now, but be aware of the limitation.
    alert("Please provide a more detailed reason for adoption (at least 10 characters).");
    return false;
  }
  return true;
}