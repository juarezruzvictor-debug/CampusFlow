const code = document.querySelector('#code');
const line = document.querySelector('#line');
const stop = document.querySelector('#stop');
function limitOptions(select, parent) {
    select.disabled = !parent;
    for (const option of select.options) {
        const allowed = !option.value || option.dataset.parent === parent;
        option.disabled = !allowed;
        option.hidden = !allowed;
    }
    if (select.selectedOptions[0]?.disabled) select.selectedIndex = 0;
}
function updateStops() { limitOptions(stop, line.value); }
function updateLines() { limitOptions(line, code.value); updateStops(); }
code.addEventListener('change', updateLines);
line.addEventListener('change', updateStops);
updateLines();
