const d1E = document.getElementById("d1"); 
const d2E = document.getElementById("d2"); 
const d3E = document.getElementById("d3"); 
const d4E = document.getElementById("d4"); 
const d5E = document.getElementById("d5"); 
const d6E = document.getElementById("d6");

const ulE = document.querySelector('.left ul');


d1E.addEventListener('click', e=>{
    addDish('naleśniki');
});

d2E.addEventListener('click', e=>{
    addDish('Lasagne szpinakowa');
});

d3E.addEventListener('click', e=>{
    addDish('Pieczona marchewka');
});

d4E.addEventListener('click', e=>{
    addDish('rosół');
});

d5E.addEventListener('click', e=>{
    addDish('tarta szparagowa');
});

d6E.addEventListener('click', e=>{
    addDish('kompot');
});

function addDish(dish){
    const liE = document.createElement('li');
    liE.textContent = dish;
    ulE.appendChild(liE);
}

const clearE = document.getElementById("clear");
clearE.addEventListener('click', e=>{
    ulE.innerHTML = '';
})
