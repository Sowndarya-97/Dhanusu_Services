const services = [
    "Housekeeping Services",
    "Security Guarding",
    "Contract Labour Supply",
    "Deep Cleaning Services",
    "Pest Control & Fumigation",
    "Payroll Management"
];

const serviceText = document.getElementById("serviceText");

let serviceIndex = 0;

setInterval(() => {

    serviceIndex++;

    if(serviceIndex >= services.length){
        serviceIndex = 0;
    }

    serviceText.textContent = services[serviceIndex];

},2500);



const slides = document.querySelectorAll(".hero-slide");
const dots = document.querySelectorAll(".dot");

let currentSlide = 0;

function showSlide(index){

    slides.forEach(slide =>
        slide.classList.remove("active")
    );

    dots.forEach(dot =>
        dot.classList.remove("active")
    );

    slides[index].classList.add("active");
    dots[index].classList.add("active");
}

document.querySelector(".next").onclick = () => {

    currentSlide++;

    if(currentSlide >= slides.length){
        currentSlide = 0;
    }

    showSlide(currentSlide);
};

document.querySelector(".prev").onclick = () => {

    currentSlide--;

    if(currentSlide < 0){
        currentSlide = slides.length - 1;
    }

    showSlide(currentSlide);
};

setInterval(() => {

    currentSlide++;

    if(currentSlide >= slides.length){
        currentSlide = 0;
    }

    showSlide(currentSlide);

},5000);

// section 2

const slider = document.querySelector(".service-slider");

document
.querySelector(".next-btn")
.addEventListener("click", () => {

    slider.scrollBy({
        left:400,
        behavior:"smooth"
    });

});

document
.querySelector(".prev-btn")
.addEventListener("click", () => {

    slider.scrollBy({
        left:-400,
        behavior:"smooth"
    });

});

/* Auto Scroll */

setInterval(() => {

    if(
        slider.scrollLeft +
        slider.clientWidth >=
        slider.scrollWidth - 10
    ){
        slider.scrollTo({
            left:0,
            behavior:"smooth"
        });
    }
    else{
        slider.scrollBy({
            left:375,
            behavior:"smooth"
        });
    }

},4000);