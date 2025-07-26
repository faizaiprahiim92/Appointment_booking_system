// Dynamic doctor selection for hospital form
document.addEventListener('DOMContentLoaded', function() {
    // Hospital department change handler
    const departmentSelect = document.getElementById('department');
    if (departmentSelect) {
        departmentSelect.addEventListener('change', function() {
            const department = this.value;
            const doctorSelect = document.getElementById('doctor');
            
            doctorSelect.innerHTML = '<option value="" selected disabled>Select Doctor</option>';
            doctorSelect.disabled = !department;
            
            if (department) {
                // This would normally come from an AJAX call in a real application
                const doctors = {
                    "Cardiology": ["Dr. Fatima Ali", "Dr. Ahmed Mohamed"],
                    "Pediatrics": ["Dr. Omar Hassan", "Dr. Aisha Abdullahi"],
                    "Orthopedics": ["Dr. Khalid Abdi", "Dr. Mariam Yusuf"],
                    "Neurology": ["Dr. Nasir Ibrahim", "Dr. Hodan Mohamed"],
                    "General": ["Dr. Amina Farah", "Dr. Mohamed Nur"]
                };
                
                doctors[department].forEach(doctor => {
                    const option = document.createElement('option');
                    option.value = doctor;
                    option.textContent = doctor;
                    doctorSelect.appendChild(option);
                });
            }
        });
    }

    // Form validation
    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })();

    // Check-out date validation for hotel form
    const checkInDate = document.getElementById('checkInDate');
    if (checkInDate) {
        checkInDate.addEventListener('change', function() {
            const checkOutDate = document.getElementById('checkOutDate');
            const selectedDate = new Date(this.value);
            
            if (this.value) {
                const nextDay = new Date(selectedDate);
                nextDay.setDate(nextDay.getDate() + 1);
                
                const nextDayFormatted = nextDay.toISOString().split('T')[0];
                checkOutDate.min = nextDayFormatted;
                
                if (!checkOutDate.value || new Date(checkOutDate.value) < nextDay) {
                    checkOutDate.value = nextDayFormatted;
                }
            }
        });
    }
});

