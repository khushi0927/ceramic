let userBox = document.querySelector('.header .flex .account-box');

document.querySelector('#user-btn').onclick = () =>{
    userBox.classList.toggle('active');
    navbar.classList.remove('active');
}

let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
    navbar.classList.toggle('active');
    userBox.classList.remove('active');
}

window.onscroll = () =>{
    userBox.classList.remove('active');
    navbar.classList.remove('active');
}
document.querySelectorAll('.navbar > ul > li > a').forEach(item => {
    item.addEventListener('click', function(event) {
        const dropdown = this.nextElementSibling;
        if (dropdown && dropdown.classList.contains('dropdown')) {
            event.preventDefault();
            dropdown.classList.toggle('show');
        }
    });
});
function validatePhoneNumber() {
    const phoneNumber = document.getElementById('number').value;
    const errorMessage = document.getElementById('error-message');

    if (phoneNumber.length !== 10 || !/^\d{10}$/.test(phoneNumber)) {
        errorMessage.style.display = 'inline';
        return false; // prevent form submission
    }
    errorMessage.style.display = 'none';
    return true;
}

document.addEventListener("DOMContentLoaded", function () {
    const messages = document.querySelectorAll(".message");
    messages.forEach((message) => {
       setTimeout(() => {
          message.remove();
       }, 1000); // 1 second delay
    });
 });