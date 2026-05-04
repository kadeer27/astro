const track = document.getElementById('atkTrack');
const leftBtn = document.querySelector('.atk-left');
const rightBtn = document.querySelector('.atk-right');

const scrollAmount = 520;

/* BUTTONS */
leftBtn.onclick = () => {
    track.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
};

rightBtn.onclick = () => {
    track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
};

/* AUTO SLIDE */
setInterval(() => {
    track.scrollBy({ left: scrollAmount, behavior: 'smooth' });
}, 4000);