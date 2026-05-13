
function geserKiri() {
  const container = document.getElementById('scrollContainer');
  container.scrollBy({
    left: -300,
    behavior: 'smooth'
  });
}

function geserKanan() {
  const container = document.getElementById('scrollContainer');
  container.scrollBy({
    left: 300,
    behavior: 'smooth'
  });
}

document.addEventListener("DOMContentLoaded", function () {

  const tamblingan = [-8.2525, 115.0886];

  const map = L.map('map').setView(tamblingan, 13);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
  }).addTo(map);


const customIcon = L.icon({
  iconUrl: "assets/foto/0b2614c3af8842f2e7bbfc4b8a1c24b154ec6586.jpg",
  iconSize: [50, 50],
  iconAnchor: [25, 50],
  popupAnchor: [0, -45],
  className: "map-photo-marker"
});

  L.marker(tamblingan, { icon: customIcon })
    .addTo(map)
    .bindPopup("🌿 Danau Tamblingan");

});

document.addEventListener("DOMContentLoaded", () => {
  const sections = document.querySelectorAll("section[id]");
  const navLinks = document.querySelectorAll(".nav-link");

  window.addEventListener("scroll", () => {
    let scrollY = window.pageYOffset;

    sections.forEach(section => {
      const sectionTop = section.offsetTop - 150;
      const sectionHeight = section.offsetHeight;
      const sectionId = section.getAttribute("id");

      if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
        navLinks.forEach(link => {
          link.classList.remove("active");
          if (link.getAttribute("href") === "#" + sectionId) {
            link.classList.add("active");
          }
        });
      }
    });
  });
});

function showToast(message) {
  const toast = document.getElementById("toast");

  toast.innerText = message;
  toast.classList.add("show");

  setTimeout(() => {
    toast.classList.remove("show");
  }, 1500);
}

document.addEventListener("DOMContentLoaded", () => {
  const elements = document.querySelectorAll(
    ".hero-text, .custom-card, .history-text, .collage img, .review-card, .rule-card"
  );

  const galleryItems = document.querySelectorAll(".g-img");

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("show");
        } else {
          entry.target.classList.remove("show");
        }
      });
    },
    { threshold: 0.2 }
  );

  elements.forEach((el) => {
    el.classList.add("hidden");
    observer.observe(el);
  });


const galleryObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      const items = entry.target.querySelectorAll(".g-img");

      if (entry.isIntersecting) {
        items.forEach((img, index) => {
          setTimeout(() => {
            img.classList.add("show");
          }, index * 150);
        });
      } else {
        
        items.forEach((img) => {
          setTimeout(() => {
            img.classList.remove("show");
          }, 400);
        });
      }
    });
  },
  {
    threshold: 0.15,
    rootMargin: "-50px 0px" 
  }
);

  const gallery = document.querySelector(".masonry");
  if (gallery) {
    galleryObserver.observe(gallery);
    galleryItems.forEach((img) => img.classList.add("hidden"));
  }
});


function goDashboard(){

  let water = document.getElementById("waterDebit").value.toLowerCase();

  let shop = document.getElementById("shop").value.toLowerCase();

  let payment = document.getElementById("payment").value.toLowerCase();

  let feedback = document.getElementById("feedback").value.toLowerCase();

  if(water !== ""){
    window.location.href = "db_1/index.php";
  }

  else if(shop !== ""){
    window.location.href = "../db_1/shop.php";
  }

  else if(payment !== ""){
    window.location.href = "../db_1/qris.php";
  }

  else if(feedback !== ""){
    window.location.href = "../db_1/feedback.php";
  }

  else{
    alert("Isi salah satu pencarian");
  }

}

let selectedMenu = "";

function pilihMenu(menu){

  selectedMenu = menu;

  document.querySelectorAll(".search-item").forEach(item => {
    item.classList.remove("active-search");
  });

  event.currentTarget.classList.add("active-search");
}

function goDashboard(){

  if(selectedMenu === "water"){
    window.location.href = "db_1/index.php";
  }

  else if(selectedMenu === "shop"){
    window.location.href = "db_1/shop.php";
  }

  else if(selectedMenu === "payment"){
    window.location.href = "db_1/qris.php";
  }

  else if(selectedMenu === "feedback"){
    window.location.href = "db_1/feedback.php";
  }

  else{
    alert("Pilih menu terlebih dahulu");
  }

}