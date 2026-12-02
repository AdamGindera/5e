const div1e = document.querySelector("div.first");
const div2e = document.querySelector("div.second");
const div3e = document.querySelector("div.third");

const section1e = document.querySelector("section.first");
const section2e = document.querySelector("section.second");
const section3e = document.querySelector("section.third");

function setDefault(){
    div1e.style.backgroundColor = "#FFAEA5";
    div2e.style.backgroundColor = "#FFAEA5";
    div3e.style.backgroundColor = "#FFAEA5";

    section1e.style.display = "none";
    section2e.style.display = "none";
    section3e.style.display = "none";
};


div1e.addEventListener("click", (e) =>{
    setDefault()
    div1e.style.backgroundColor = "Mistyrose";
    section1e.style.display = "block";
})

div2e.addEventListener("click", (e) =>{
    setDefault()
    div2e.style.backgroundColor = "Mistyrose";
    section2e.style.display = "block";
})

div3e.addEventListener("click", (e) =>{
    setDefault()
    div3e.style.backgroundColor = "Mistyrose";
    section3e.style.display = "block";
})