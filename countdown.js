// assets/js/countdown.js
class CountdownTimer {
  constructor(element) {
    this.element = element;
    this.dueDate = new Date(parseInt(element.dataset.due) * 1000);
    this.daysSpan = element.querySelector(".days");
    this.hoursSpan = element.querySelector(".hours");
    this.minutesSpan = element.querySelector(".minutes");
    this.secondsSpan = element.querySelector(".seconds");
    this.interval = null;
    this.alarmPlayed = false;
    this.start();
  }

  start() {
    this.update();
    this.interval = setInterval(() => this.update(), 1000);
  }

  update() {
    const now = new Date();
    const distance = this.dueDate - now;

    if (distance < 0) {
      this.daysSpan.textContent = "00";
      this.hoursSpan.textContent = "00";
      this.minutesSpan.textContent = "00";
      this.secondsSpan.textContent = "00";

      if (!this.alarmPlayed) {
        this.playAlarm();
      }

      clearInterval(this.interval);
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor(
      (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60),
    );
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    this.daysSpan.textContent = String(days).padStart(2, "0");
    this.hoursSpan.textContent = String(hours).padStart(2, "0");
    this.minutesSpan.textContent = String(minutes).padStart(2, "0");
    this.secondsSpan.textContent = String(seconds).padStart(2, "0");
  }

  playAlarm() {
    this.alarmPlayed = true;

    // Play sound
    const audio = new Audio("..assets/audio/alarm.mp3");
    audio.loop = true;
    audio.play();

    // Show popup
    const modal = document.createElement("div");
    modal.className = "alarm-modal";
    modal.innerHTML = `
            <div class="alarm-content">
                <i class="fas fa-bell"></i>
                <h2>Time's Up!</h2>
                <p>Your task deadline has been reached!</p>
                <button class="btn-primary" onclick="this.closest('.alarm-modal').remove(); audio.pause();">
                    Dismiss
                </button>
            </div>
        `;
    document.body.appendChild(modal);
  }
}

// Initialize all countdown timers
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".countdown").forEach((countdown) => {
    new CountdownTimer(countdown);
  });
});
