const seats = document.querySelectorAll('.seat:not(.booked)');
const selectedSeatsInput = document.getElementById('selectedSeats');

let selectedSeats = [];

seats.forEach(seat => {
    seat.addEventListener('click', () => {
        const seatNumber = seat.dataset.seat;

        if (selectedSeats.includes(seatNumber)) {
            selectedSeats = selectedSeats.filter(s => s !== seatNumber);
            seat.classList.remove('selected');
        } else {
            selectedSeats.push(seatNumber);
            seat.classList.add('selected');
        }

        selectedSeatsInput.value = selectedSeats.join(',');
    });
});
