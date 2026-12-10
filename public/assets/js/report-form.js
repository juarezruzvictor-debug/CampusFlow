const type = document.querySelector('#type');
function updateMinutes() {
    const delay = type.value === 'delay';
    document.querySelector('#delay-field').hidden = !delay;
    document.querySelector('#minutes').disabled = !delay;
    document.querySelector('#minutes').required = delay;
}
type.addEventListener('change', updateMinutes);
updateMinutes();
