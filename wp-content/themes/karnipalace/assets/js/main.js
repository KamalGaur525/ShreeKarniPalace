document.addEventListener("DOMContentLoaded", function () {

  /* ======================================
     MOBILE MENU TOGGLE
  ====================================== */
  const toggle = document.querySelector('.menu-toggle');
  const sidebar = document.getElementById('mobileSidebar');
  const closeBtn = document.querySelector('.close-menu');

  if (toggle && sidebar && closeBtn) {
    toggle.addEventListener('click', () => {
      sidebar.classList.add('active');
    });

    closeBtn.addEventListener('click', () => {
      sidebar.classList.remove('active');
    });
  }

  /* ======================================
     NAVBAR SCROLL EFFECT
  ====================================== */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    if (navbar) {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    }
  });

  /* ======================================
     ROOMS DATA & TAB SWITCH
  ====================================== */
  const roomData = {
    single: {
      title: "King Room",
      desc: "Experience luxury with a spacious living area, king-sized four-poster bed, and views of the palace gardens.",
      bed: "1 King Bed",
      size: "350 SQ FT",
      img: themeData.themeUrl + "/assets/img/king-size-room.jpeg"
    },
    couple: {
      title: "Deluxe Room",
      desc: "Traditional Rajasthani architecture with modern amenities for a comfortable stay.",
      bed: "1 King Bed",
      size: "500 SQ FT",
      img: themeData.themeUrl + "/assets/img/Dulex-rooms.jpeg"
    },
    family: {
      title: "Twin Room",
      desc: "Two bedrooms with antique decor reflecting royal heritage.",
      bed: "2 Queen Beds",
      size: "850 SQ FT",
      img: themeData.themeUrl + "/assets/img/qwen-rooms.jpeg"
    },
    vip: {
      title: "Super Deluxe Room",
      desc: "Private villa with plunge pool, personal service, and complete privacy.",
      bed: "Master Bedroom",
      size: "1200 SQ FT",
      img: themeData.themeUrl + "/assets/img/standard-room.jpeg"
    }
  };

  // Expose function globally (HTML onclick needs this)
  window.changeRoom = function (type, element) {
    document.querySelectorAll('.r-link').forEach(el => el.classList.remove('active'));
    element.classList.add('active');

    const display = document.getElementById('room-display');
    if (!display) return;

    display.classList.add('fade');

    setTimeout(() => {
      const data = roomData[type];
      if (!data) return;

      document.getElementById('room-title').innerText = data.title;
      document.getElementById('room-desc').innerText = data.desc;
      document.getElementById('room-bed').innerText = data.bed;
      document.getElementById('room-size').innerText = data.size;
      document.getElementById('room-img').src = data.img;

      display.classList.remove('fade');
    }, 400);
  };

  /* ======================================
     SCROLL REVEAL ANIMATION
  ====================================== */
  function revealOnScroll() {
    document.querySelectorAll('.reveal').forEach(el => {
      const top = el.getBoundingClientRect().top;
      if (top < window.innerHeight - 150) {
        el.classList.add('active');
      }
    });
  }

  window.addEventListener('scroll', revealOnScroll);
  revealOnScroll(); // initial call

  /* ======================================
     AMENITIES IMAGE SWITCH (FIXED)
  ====================================== */
  const imageHolder = document.querySelector('.amenity-img-holder');
  const amenityItems = document.querySelectorAll('.amenity-item');

  const amenityImages = {
    "Elite Rooms": themeData.themeUrl + "/assets/img/Dulex-rooms.jpeg",
    "Rooftop Restaurant": themeData.themeUrl + "/assets/img/rooftop restaurant.jpeg",
    "The Bar": themeData.themeUrl + "/assets/img/The bar.jpeg",
    "Banquet Hall": themeData.themeUrl + "/assets/img/Banquet hall.jpeg",
    "Wedding Garden": themeData.themeUrl + "/assets/img/wedding garden.jpeg"
  };

  if (imageHolder && amenityItems.length > 0) {

    // smooth fade
    imageHolder.style.transition = "opacity 0.5s ease-in-out";
    imageHolder.style.opacity = "1";

    // ✅ DEFAULT IMAGE ON FIRST LOAD
    const firstTitle = amenityItems[0].querySelector('h3').innerText.trim();
    const firstImage = amenityImages[firstTitle];

    if (firstImage) {
      imageHolder.style.backgroundImage = `url('${firstImage}')`;
    }

    // click change image
    amenityItems.forEach(item => {
      item.addEventListener('click', () => {
        const title = item.querySelector('h3').innerText.trim();
        const newImage = amenityImages[title];
        if (!newImage) return;

        imageHolder.style.opacity = "0";
        setTimeout(() => {
          imageHolder.style.backgroundImage = `url('${newImage}')`;
          imageHolder.style.opacity = "1";
        }, 250);
      });
    });
  }

});
