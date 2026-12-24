const form = document.getElementById('bikeForm');
const table = document.getElementById('bikeTable');

form.addEventListener('submit', function (event) {
    event.preventDefault();

    const row = table.insertRow();
    row.insertCell().textContent = form.elements.model.value;
    row.insertCell().textContent = form.elements.price.value;
    row.insertCell().textContent = form.elements.quantity.value;

    const button = document.createElement('button');
    button.textContent = 'Delete';
    button.addEventListener('click', function (){
        row.remove();
    });
    row.insertCell().appendChild(button);

    form.reset();
});