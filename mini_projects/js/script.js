let profile = document.querySelector('.header .flex .profile');
let userBtn = document.querySelector('#user-btn');

if(userBtn){
   userBtn.onclick = () => {
      profile.classList.toggle('active');
   }
}

window.onscroll = () => {
   if(profile){
      profile.classList.remove('active');
   }
}

document.querySelectorAll('input[type="number"]').forEach(inputNumber => {
   inputNumber.oninput = () => {
      if(inputNumber.value.length > inputNumber.maxLength) inputNumber.value = inputNumber.value.slice(0, inputNumber.maxLength);
   };
});

// dark/light mode toggle
let themeBtn = document.querySelector('#theme-btn');

if(themeBtn){
   if(localStorage.getItem('theme') == 'dark'){
      document.documentElement.classList.add('dark-mode');
      themeBtn.classList.remove('fa-moon');
      themeBtn.classList.add('fa-sun');
   }

   themeBtn.onclick = () => {
      document.documentElement.classList.toggle('dark-mode');
      if(document.documentElement.classList.contains('dark-mode')){
         themeBtn.classList.remove('fa-moon');
         themeBtn.classList.add('fa-sun');
         localStorage.setItem('theme', 'dark');
      }else{
         themeBtn.classList.remove('fa-sun');
         themeBtn.classList.add('fa-moon');
         localStorage.setItem('theme', 'light');
      }
   }
}

