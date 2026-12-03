// JavaScript validates the information before sending it to PHP.
const form = document.getElementById('regForm');
function validateForm(event) {
    const name = document.getElementById('name').value.trim();
    const usn = document.getElementById('usn').value.trim();
    const email = document.getElementById('email').value.trim();
    const mobile = document.getElementById('mobile').value.trim();
    const address = document.getElementById('address').value.trim();
    let message = '';
    if (!name || !usn || !address) message = 'Please fill all required fields.';
    else if (!/^[0-9]{10}$/.test(mobile)) message = 'Enter a valid 10-digit mobile number.';
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) message = 'Enter a valid email address.';
    if (message) {
        event.preventDefault();
        const output = document.getElementById('formMessage');
        output.textContent = message;
        output.hidden = false;
    }
}
form.addEventListener('submit', validateForm);
// jQuery provides interactive focus styling, uppercase USN and reset behavior.
if (window.jQuery) {
    $(function () {
        $('#usn').on('input', function () { $(this).val($(this).val().toUpperCase()); });
        $('#regForm input, #regForm textarea, #regForm select').on('focus', function () {
            $(this).closest('div').addClass('active-field');
        }).on('blur', function () { $(this).closest('div').removeClass('active-field'); });
        $('#regForm').on('input change reset', function () { $('#formMessage').attr('hidden', true).text(''); });
    });
} else {
    form.addEventListener('reset', function () { document.getElementById('formMessage').hidden = true; });
}

// Update the completion meter as fields are filled in.
function updateProgress() {
    const fields = ['name','usn','dob','gender','email','mobile','address','course','semester'];
    const values = new FormData(form);
    const count = fields.filter(key => String(values.get(key) || '').trim() !== '').length;
    document.getElementById('progress').value = count;
    document.getElementById('progressLabel').textContent = count + ' of 9 fields completed';
}
form.addEventListener('input', updateProgress);
form.addEventListener('change', updateProgress);
form.addEventListener('reset', () => setTimeout(updateProgress, 0));
updateProgress();
