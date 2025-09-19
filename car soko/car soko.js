// Sidebar Menu (already smooth from CSS)
const sidebar = document.querySelector(".sidebar");
const menuToggle = document.querySelector(".menu-toggle");
const closeMenuBtn = document.querySelector(".sidebar a:last-child");

menuToggle.addEventListener("click", () => {
  sidebar.classList.add("active");
});

closeMenuBtn.addEventListener("click", (e) => {
  e.preventDefault();
  sidebar.classList.remove("active");
});

// Search Toggle
const searchToggle = document.querySelector(".search-toggle");
let searchBar;

searchToggle.addEventListener("click", () => {
  if (!searchBar) {
    searchBar = document.createElement("div");
    searchBar.innerHTML = `
      <input type="text" placeholder="Search cars..." 
             style="width: 80%; padding: 10px; border: 1px solid #ccc; margin: 10px;">
      <button style="padding: 10px; background:#111; color:white; border:none; cursor:pointer;">Search</button>
    `;
    searchBar.style.position = "fixed";
    searchBar.style.top = "70px";
    searchBar.style.left = "50%";
    searchBar.style.transform = "translateX(-50%)";
    searchBar.style.background = "white";
    searchBar.style.padding = "10px";
    searchBar.style.boxShadow = "0 4px 10px rgba(0,0,0,0.2)";
    searchBar.classList.add("fade-in");
    document.body.appendChild(searchBar);
  } else {
    // Fade out before removing
    searchBar.classList.remove("fade-in");
    searchBar.classList.add("fade-out");
    setTimeout(() => {
      searchBar.remove();
      searchBar = null;
    }, 400); // match animation time
  }
});

// Login Toggle
const loginToggle = document.querySelector(".login-toggle");
let loginPopup;

loginToggle.addEventListener("click", () => {
  if (!loginPopup) {
    loginPopup = document.createElement("div");
    loginPopup.innerHTML = `
      <div style="background:white; padding:20px; border-radius:8px; width:300px; text-align:center;">
        <h2>Login</h2>
        <input type="text" placeholder="Username" style="width:100%; margin:10px 0; padding:10px;">
        <input type="password" placeholder="Password" style="width:100%; margin:10px 0; padding:10px;">
        <button style="padding:10px; background:#111; color:white; border:none; width:100%; margin-top:10px;">Login</button>
        <p style="margin-top:10px; cursor:pointer; color:red;" id="closeLogin">Close</p>
      </div>
    `;
    loginPopup.style.position = "fixed";
    loginPopup.style.top = "0";
    loginPopup.style.left = "0";
    loginPopup.style.width = "100%";
    loginPopup.style.height = "100%";
    loginPopup.style.background = "rgba(0,0,0,0.6)";
    loginPopup.style.display = "flex";
    loginPopup.style.justifyContent = "center";
    loginPopup.style.alignItems = "center";
    loginPopup.classList.add("fade-in");
    document.body.appendChild(loginPopup);

    // Close login popup with fade
    document.getElementById("closeLogin").onclick = () => {
      loginPopup.classList.remove("fade-in");
      loginPopup.classList.add("fade-out");
      setTimeout(() => {
        loginPopup.remove();
        loginPopup = null;
      }, 400);
    };
  }
});
// Contact Form Submission (basic alert for demo)
const contactForm = document.getElementById("contactForm");
contactForm.addEventListener("submit", (e) => {
  e.preventDefault();
  alert("Message sent!");
});
// Cover Slideshow
const cover = document.querySelector(".cover");

// Array of background images
const images = [
  "https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1350&q=80",
  "https://images.unsplash.com/photo-1503736334956-4c8f8e92946d?auto=format&fit=crop&w=1350&q=80",
  "https://images.unsplash.com/photo-1549924231-f129b911e442?auto=format&fit=crop&w=1350&q=80",
  "https://images.unsplash.com/photo-1616422538360-33a0ef2f8a7c?auto=format&fit=crop&w=1350&q=80"
];

let currentIndex = 0;

// Function to change background
function changeBackground() {
  cover.style.backgroundImage = `url(${images[currentIndex]})`;
  currentIndex = (currentIndex + 1) % images.length;
}

// Initial background
changeBackground();

// Change every 5 seconds
setInterval(changeBackground, 5000);
// Initial fade-in animation
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("fade-in");
});