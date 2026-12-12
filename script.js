const operation = document.getElementById('operation');
const mathChoice = document.getElementById('math_choice');

function show(id, visible) {
    const element = document.getElementById(id);
    if (element) element.style.display = visible ? 'block' : 'none';
}

function updateOperationFields() {
    const value = operation ? operation.value : '';
    ['ageFields', 'mathFields', 'cityFields', 'colorFields', 'imageFields'].forEach(id => show(id, false));
    if (value === 'age') show('ageFields', true);
    if (value === 'math') {
        show('mathFields', true);
        updateMathFields();
    }
    if (value === 'city') show('cityFields', true);
    if (value === 'color') show('colorFields', true);
    if (value === 'image') show('imageFields', true);
}

function updateMathFields() {
    if (!mathChoice) return;
    show('factorialFields', mathChoice.value === 'factorial');
    show('equationFields', mathChoice.value === 'equation');
    show('dayFields', mathChoice.value === 'day');
}

if (operation) operation.addEventListener('change', updateOperationFields);
if (mathChoice) mathChoice.addEventListener('change', updateMathFields);
updateOperationFields();
