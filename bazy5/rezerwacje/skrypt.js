const participantE = document.getElementById("participant");
const reservationE = document.getElementById("reservation");
const firstInputsE = document.querySelectorAll('.first input')
const secondInputsE = document.querySelectorAll('.second input, .second select')
const forwardBtn = document.getElementById("forward");
const backwardBtn = document.getElementById("backwards"); 
const img = document.getElementById("img");
const city = document.getElementById("city");

// const picturesE = ['1.jpg', '2.jpg', '3.jpg'];
// const placesE = ['Barcelona', 'Rzym', 'Londyn'];
const array = [
    {img: "1.jpg", city: "Barcelona"},
    {img: "2.jpg", city: "Rzym"},
    {img: "3.jpg", city: "Londyn"}
];
let pictureNumber = 0;


participantE.addEventListener("click", () =>{
    firstInputsE.forEach(el=>{
        el.disabled = false
    })
    secondInputsE.forEach(el=>{
        el.disabled = true
    })
    participantE.style.backgroundColor = 'DodgerBlue';
    reservationE.style.backgroundColor = 'SkyBlue';
})

reservationE.addEventListener("click", () =>{
    firstInputsE.forEach(el=>{
        el.disabled = true
    })
    secondInputsE.forEach(el=>{
        el.disabled = false
    })
participantE.style.backgroundColor = 'SkyBlue';
reservationE.style.backgroundColor = 'DodgerBlue';
})

forwardBtn.addEventListener("click", ()=>{
    if (pictureNumber == array.length-1){
        pictureNumber = 0;
    } else {
        pictureNumber++;
    }
    img.src = array[pictureNumber].img;
    city.textContent = array[pictureNumber].city;
});

backwardBtn.addEventListener("click", ()=>{
    if (pictureNumber == 0){
        pictureNumber = array.length-1
    } else {
        pictureNumber--;
    }
    img.src = array[pictureNumber].img;
    city.textContent = array[pictureNumber].city;
});

