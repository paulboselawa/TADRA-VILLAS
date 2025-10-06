document.addEventListener("DOMContentLoaded", () => {
  const roomType = document.getElementById("roomType");
  const checkIn = document.getElementById("checkIn");
  const checkOut = document.getElementById("checkOut");
  const adults = document.getElementById("adults");
  const children = document.getElementById("children");
  const infants = document.getElementById("infants");

  function updateSummary() {
    const selectedRoom = roomType?.options[roomType.selectedIndex];
    const roomName = selectedRoom?.value || "-";
    const pricePerNight = parseInt(selectedRoom?.dataset.price || 0);

    const inDate = checkIn?.value;
    const outDate = checkOut?.value;
    let nights = 0;

    if (inDate && outDate) {
      const inTime = new Date(inDate);
      const outTime = new Date(outDate);
      nights = (outTime - inTime) / (1000 * 60 * 60 * 24);
      if (nights < 0) nights = 0;
    }

    const totalGuests = `${adults?.value || 0} Adults, ${children?.value || 0} Children, ${infants?.value || 0} Infants`;
    const totalPrice = nights * pricePerNight;

    document.getElementById("summaryRoom").innerText = roomName;
    document.getElementById("summaryCheckIn").innerText = inDate || "-";
    document.getElementById("summaryCheckOut").innerText = outDate || "-";
    document.getElementById("summaryNights").innerText = nights;
    document.getElementById("summaryGuests").innerText = totalGuests;
    document.getElementById("summaryTotal").innerText = totalPrice;
  }

  [roomType, checkIn, checkOut, adults, children, infants].forEach(el => {
    if (el) el.addEventListener("input", updateSummary);
  });

  const form = document.getElementById("reservationForm");
  if (form) {
    form.addEventListener("submit", function() {
      const totalPrice = document.getElementById("summaryTotal").innerText;
      document.getElementById("totalPrice").value = totalPrice;
    });
  }
});
