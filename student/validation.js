document.addEventListener("DOMContentLoaded", function() {
    const nameInput = document.querySelector('input[name="fio"]');
    const phoneInput = document.querySelector('input[name="phone"]');

    if (nameInput) {
        nameInput.addEventListener("input", function() {
            this.value = this.value.replace(/[^a-zA-Zа-яА-ЯёЁ\s\-]/g, "");
            if (this.value.trim().length >= 3) {
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
            }
        });
    }

    if (phoneInput) {
        phoneInput.addEventListener("input", function() {
            this.value = this.value.replace(/[^0-9+\-\(\)\s]/g, "");
            if (this.value.trim().length >= 7) {
                this.classList.add("valid");
            } else {
                this.classList.remove("valid");
            }
        });
    }
});