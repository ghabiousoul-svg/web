const myslide = document.querySelectorAll('.myslide'),
 dot= document.querySelectorAll('.dot');
 let counter = 1;
 slidefun(counter);
 
 let timer = setInterval(autoslide, 8000);
 function autoslide (){
    counter += 1;
    slidefun(counter);
 }
 function plusSlide(n){
    counter += n;
    slidefun(counter);
    resetTimer();
 }
 function currentSlide(n){
    counter = n;
    slidefun(counter);
    resetTimer();
 }
 function resetTimer(){
    clearInterval(timer);
    timer = setInterval(autoslide, 8000);

 }

 function slidefun(n){
    let i;
    for(i=0;i<myslide.length;i++){
        myslide[i].style.display="none"
    }
    for(i=0;i<dot.length;i++){
        dot[i].classList.remove('active');
    }
    if(n> myslide.length){
        counter = 1;
    }
    if(n<1){
        counter = myslide.length;
    }
    myslide[counter - 1].style.display="block";
    dot[counter - 1].classList.add('active');
}

 
  /*
const navigation = document.querySelector("navigation");

menuBtn.addEventListener("click",() => {
    menuBtn.classlist.toggle("active");
    navigation.classlist.toggle("active");

})
const btns =document.querySelectorAll(".nav-btn");
const slides =document.querySelectorAll(".img-slide");
const contents =document.querySelectorAll(".content");

var sliderNav = function(manual){
    btns.forEach((btn) =>{
        btn.classList.remove("active");
    })
    slides.forEach((slide) =>{
        slide.classList.remove("active");
    })
    contents.forEach((content) =>{
        content.classList.remove("active");
    })
    btns[manual].classList.add("active");
    slides[manual].classList.add("active");
    contents[manual].classList.add("active");
   
    btns.forEach((btn,i)=>{
        btn.addEventListener("click",()=>{
            sliderNav(i)
        });
    });
}*/
/*
let homeSwiper = new Swiper(".home-swiper",{
    spaceBetween:30,
    loop: true,
    pagination:{
        el:"swiper-pagination",
        clickable:true,
    },
    autoplay:{
        delay:3000, 
        disblaOnInteraction:false,
    },
});
const sr = ScrollReveal({
    origin:"top",
    distance:"60px",
    duration:2500,
    delay:400,
});
sr.reveal(".home-swiper");
*/
