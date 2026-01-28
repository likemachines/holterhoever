import Swiper from 'swiper/bundle';
import barba from '@barba/core';
import gsap from "gsap";
var imagesLoaded = require('imagesloaded');

function init() {
    const loader = document.querySelector(".loader");
    const loaderLogo = document.querySelector(".loader__logo");
    // reset position of the loading screen
    gsap.set(loader, {
      yPercent: -100,
      transformOrigin: "center center",
      autoAlpha: 1,
    });
  
    // transition loader in
    function loaderIn() {
      console.log('loader in');
      var loaderIn = gsap.timeline({});
      return (
        loaderIn.fromTo(
          loader,
          {
            yPercent: -100,
          },
          {
            duration: 0.35,
            yPercent: 0,
            ease: "Power4.inOut",
            transformOrigin: "center center",
          }
        ),
        loaderIn.fromTo(
          loaderLogo,
          {
            width: "0px",
          },
          {
            delay: 0.35,
            width: "100%",
            ease: "Power4.inOut",
          },
          "=-0.35"
        )
      );
    }
  
    // transition loader out
    function loaderAway(data) {
      //removeNavMenu();
      // GSAP tween to hide the loading screen
      const imgLoad = imagesLoaded(data.next.container, { background: true });
      imgLoad.on('done', () => {
        console.log('all images loaded, preloader goes away');
        console.log("loader away");
   
        return (
          gsap.to(loader, {
            duration: 0.35,
            yPercent: 100,
            transformOrigin: "center center",
            ease: "Power4.inOut",
          }),
          gsap.to(loaderLogo, {
       
            
            ease: "Power4.inOut",
          })
        );
    
      });
    }
  
    // add class when transition starts
    barba.hooks.before(() => {
      document.querySelector("html").classList.add("is-transitioning");
      barba.wrapper.classList.add("is-animating");
    });
  
    // remove class when transition ends
    barba.hooks.after(() => {
      document.querySelector("html").classList.remove("is-transitioning");
      barba.wrapper.classList.remove("is-animating");
      body.classList.remove('state--appointment');
      body.classList.remove('state--navigation');
      initHeaderScroll();
    });
  
    // on page enter
    barba.hooks.enter((data) => {
      // scroll to the top of the page
      setTimeout(() => {
        window.scrollTo(0, 0);
      }, "200");
      // highlight header nav
      var currentUrl = window.location.href;
      var currentMenuItem = document.querySelector("#header__navigation ul li.current-menu-item");
      
      if (currentMenuItem) {
        currentMenuItem.classList.remove("current-menu-item");
      }
      
      var links = document.querySelectorAll('#header__navigation ul li a');
      
      links.forEach(function(link) {
        if (link.href === currentUrl) {
          link.parentElement.classList.add("current-menu-item");
        }
      });

      appointmentLinks();
      accessibilityFix()

        // highlight footer nav
        /*
        var currentFooterMenuItem = document.querySelector("#footer__navigation ul li.current-menu-item");
        
        if (currentFooterMenuItem) {
            currentFooterMenuItem.classList.remove("current-menu-item");
        }
        
        var footerLinks = document.querySelectorAll('#footer__navigation ul li a');
        
        footerLinks.forEach(function(footerlink) {
            if (footerlink.href === currentUrl) {
                footerlink.parentElement.classList.add("current-menu-item");
            }
        });
        */
    });
  
    // run navbutton Script
    //navButtonClick();
  
    barba.init({
      debug: false,
      timeout: 10000,
      transitions: [
        {
          async leave() {
            await loaderIn();
          },
          enter(data) {
            loaderAway(data);
          },
        },
      ],
      views: [
        {
          namespace: "home",
          afterEnter(data) {
            heroSwiper();
            serviceLinksSwiper();
          },
        },
        {
        namespace: "service",
          afterEnter(data) {
             heroSwiper();
             accordion();
            },
        },
        {
          namespace: "service-detail",
          afterEnter(data) {
            accordion();
          },
        },
        {
          namespace: "projects",
          afterEnter(data) {
            projectSwiper();
          },
        },
        {
          namespace: "team",
          afterEnter(data) {
            heroSwiper();
          },
        },
        {
          namespace: "team-detail",
          afterEnter(data) {
            teamSwiper();
            accordion();
          },
        },
        {
          namespace: "jobs",
          afterEnter(data) {
            teamSwiper();
          },
        },
        {
          namespace: "contact",
          beforeEnter(data) {

          },
        },
      ],
    });
  }
  
  window.addEventListener("load", function () {
    init();
    //console.log('init')
  });
  
  // header scroll
  function initHeaderScroll() {
const header = document.getElementById("header");
  if (!header) return;

  const updateHeader = () => {
    header.classList.toggle("scrolled", window.scrollY > 1);
  };

  // run immediately
  updateHeader();

  // avoid duplicate listeners
  window.removeEventListener("scroll", updateHeader);
  window.addEventListener("scroll", updateHeader);
}
document.addEventListener("DOMContentLoaded", initHeaderScroll);
// hero swiper
function heroSwiper() {
    var heroSwiper = new Swiper(".hero__swiper", {
        pagination: {
          el: ".hero__pagination",
          type: 'custom',
          renderCustom: function (swiper, current, total) {
              return '<span class="number">'+ current +'</span>' + '<span class="divider"><span class="progress"></span></span><span class="number">'+(total)+'</span>'; 
          }
        },
        effect: "fade",
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        on: {
          autoplayTimeLeft(s, time, progress) {
            document.querySelector(".hero__pagination .progress").style.setProperty("--progress", (1 - progress) * 100 + "%");
          }
        }
    });
    var heroSwiperMobile = new Swiper(".hero__swiper--mobile", {
      pagination: {
        el: ".hero__pagination--mobile",
        type: 'custom',
        renderCustom: function (swiper, current, total) {
            return '<span class="number">'+ current +'</span>' + '<span class="divider"><span class="progress"></span></span><span class="number">'+(total)+'</span>'; 
        }
      },
      effect: "fade",
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      on: {
        autoplayTimeLeft(s, time, progress) {
          document.querySelector(".hero__pagination--mobile .progress").style.setProperty("--progress", (1 - progress) * 100 + "%");
        }
      }
  });
}

// service links swiper
function serviceLinksSwiper() {

  var serviceLinksSwiper = new Swiper(".service-links__swiper", {
      pagination: {
        el: ".service-links__pagination",
        type: 'custom',
        renderCustom: function (swiper, current, total) {
          return '<span class="number">'+ current +'</span>' + '<span class="divider"><span class="progress"></span></span><span class="number">'+(total)+'</span>'; 
        }
      },
      effect: "fade",
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      on: {
        autoplayTimeLeft(s, time, progress) {
          document.querySelector(".service-links__pagination .progress").style.setProperty("--progress", (1 - progress) * 100 + "%");
        }
      }
  });
}

// team swiper
function teamSwiper() {
  var serviceLinksSwiper = new Swiper(".team__swiper", {
      pagination: {
        el: ".team__pagination",
        type: 'custom',
        renderCustom: function (swiper, current, total) {
          return '<span class="number">'+ current +'</span>' + '<span class="divider"><span class="progress"></span></span><span class="number">'+(total)+'</span>'; 
        }
      },
      effect: "fade",
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      on: {
        autoplayTimeLeft(s, time, progress) {
          document.querySelector(".team__pagination .progress").style.setProperty("--progress", (1 - progress) * 100 + "%");
        }
      }
  });
  var serviceLinksSwiper = new Swiper(".team__swiper--mobile", {
    pagination: {
      el: ".team__pagination--mobile",
      type: 'custom',
      renderCustom: function (swiper, current, total) {
        return '<span class="number">'+ current +'</span>' + '<span class="divider"><span class="progress"></span></span><span class="number">'+(total)+'</span>'; 
      }
    },
    effect: "fade",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    on: {
      autoplayTimeLeft(s, time, progress) {
        document.querySelector(".team__pagination--mobile .progress").style.setProperty("--progress", (1 - progress) * 100 + "%");
      }
    }
});
}

// Project swiper
function projectSwiper() {
  var projectSwiper = new Swiper(".project__swiper", {
    
       slidesPerView: "auto",
      spaceBetween: 15,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
  });
}

// accordion
function accordion() {
  var acc = document.getElementsByClassName("row--accordion");
  acc = Array.prototype.slice.call(acc); // für Arrow-Navigation

  // Init: ARIA & Keyboard
  acc.forEach(function(item, i) {
    // Das klickbare Element selbst zugänglich machen
    item.setAttribute("role", "button");
    item.setAttribute("tabindex", "0");

    // Panel finden
    var panel = item.querySelector(".accordion__content");
    if (!panel) return;

    // IDs/Relationen setzen
    var btnId = item.id || ("accordion-" + (i + 1));
    var panelId = panel.id || ("panel-" + (i + 1));
    item.id = btnId;
    panel.id = panelId;

    item.setAttribute("aria-controls", panelId);
    panel.setAttribute("role", "region");
    panel.setAttribute("aria-labelledby", btnId);

    // Startzustand übernehmen: .active = offen
    var isOpen = item.classList.contains("active");
    item.setAttribute("aria-expanded", isOpen ? "true" : "false");
    panel.setAttribute("aria-hidden", isOpen ? "false" : "true");
    panel.style.overflow = "hidden"; // für maxHeight-Animation
    panel.style.maxHeight = isOpen ? panel.scrollHeight + "px" : null;

    // Maus-Klick
    item.addEventListener("click", function(e) {
      // nur echte Clicks/tastaturlose Pointer (nicht wenn man z.B. Text im Panel klickt)
      if (e.currentTarget !== item) return;
      toggleItem(item, acc);
    });

    // Tastatur: Enter/Space togglen, ↑/↓, Home/End
    item.addEventListener("keydown", function(e) {
      var idx = acc.indexOf(item);
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        toggleItem(item, acc);
      } else if (e.key === "ArrowDown") {
        e.preventDefault();
        (acc[idx + 1] || acc[0]).focus();
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        (acc[idx - 1] || acc[acc.length - 1]).focus();
      } else if (e.key === "Home") {
        e.preventDefault();
        acc[0].focus();
      } else if (e.key === "End") {
        e.preventDefault();
        acc[acc.length - 1].focus();
      }
    });
  });

  function toggleItem(target, all) {
    var targetPanel = target.querySelector(".accordion__content");
    var isOpen = target.classList.contains("active");

    // Alle anderen schließen (wie in deinem Code)
    for (var j = 0; j < all.length; j++) {
      var it = all[j];
      if (it !== target) closeItem(it);
    }

    // Ziel togglen
    if (isOpen) closeItem(target);
    else openItem(target);
  }

  function openItem(item) {
    var panel = item.querySelector(".accordion__content");
    item.classList.add("active");
    item.setAttribute("aria-expanded", "true");
    if (panel) {
      panel.setAttribute("aria-hidden", "false");
      // Animation wie bei dir (maxHeight)
      panel.style.maxHeight = panel.scrollHeight + "px";
    }
  }

  function closeItem(item) {
    var panel = item.querySelector(".accordion__content");
    item.classList.remove("active");
    item.setAttribute("aria-expanded", "false");
    if (panel) {
      panel.setAttribute("aria-hidden", "true");
      panel.style.maxHeight = null;
    }
  }
}

// appointment button
const body = document.body;
const appointmentButton = document.getElementById('header__appointment');

appointmentButton.addEventListener('click', function() {
  body.classList.toggle('state--appointment');
  body.classList.remove('state--navigation');
});

// navbutton
const navButton = document.getElementById('header__navbutton');

navButton.addEventListener('click', function() {
  body.classList.remove('state--appointment');
  body.classList.toggle('state--navigation');
});
/*
// if element is in viewport
const inViewport = (elem) => {
  let allElements = document.querySelectorAll(elem);
  let windowHeight = window.innerHeight;
  const elems = () => {
      for (let i = 0; i < allElements.length; i++) {  //  loop through the sections
          let viewportOffset = allElements[i].getBoundingClientRect();  //  returns the size of an element and its position relative to the viewport
          let top = viewportOffset.top;  //  get the offset top
          if(top < windowHeight){  //  if the top offset is less than the window height
              allElements[i].classList.add('in-viewport');  //  add the class
          } else{
             // allElements[i].classList.remove('in-viewport');  //  remove the class
          }
      }
  }
  elems();
  window.addEventListener('scroll', elems);
}
function revealLine(){
  inViewport('.line');  //  run the function on all section elements
}
revealLine()
*/

function appointmentLinks(){
  var appointmentLinks = document.querySelectorAll('.toggleDrFlexAppointments a');
  appointmentLinks.forEach((appointmentLink) => {
    appointmentLink.addEventListener('click', (e) => {
      e.preventDefault();
      console.log('toggleDrFlexAppointments')
      toggleDrFlexAppointments();
    });
  });
var onlineAppointmentAlt = document.querySelectorAll('a[href="#onlineappointment"]');
if (onlineAppointmentAlt && onlineAppointmentAlt.length > 0) {
  for (var onlineAppointmentAltButton of onlineAppointmentAlt) {
    // href überschreiben
    onlineAppointmentAltButton.setAttribute('href', 'javascript:;');

    // Click-Event behalten
    onlineAppointmentAltButton.addEventListener('click', function(e) {
      e.preventDefault();
      toggleDrFlexAppointments();
    });
  }
}
  
}
appointmentLinks()

function accessibilityFix(){
  /*
    window.addEventListener("load", function () {
    document.querySelectorAll('img.leaflet-marker-icon[role="button"]').forEach(img => {
        img.setAttribute('aria-label', 'Karteninfos');
      });
    document.querySelectorAll('fieldset.hidden-fields-container').forEach(fieldset => {
      if (!fieldset.querySelector('legend')) {
        const legend = document.createElement('legend');
        legend.textContent = 'Versteckte Felder';
        fieldset.prepend(legend);
      }
    });
      document.querySelectorAll('div.leaflet-tile-container img:not([alt])').forEach(img => {
      img.setAttribute('alt', '');
       img.setAttribute('role', 'presentation');
    });
  });
    // Space oder Enter aktivieren den "Button"
  document.querySelectorAll('a[role="button"]').forEach(el => {
    el.addEventListener('keydown', e => {
      if (e.key === ' ' || e.key === 'Enter') {
        e.preventDefault();
        el.click();
      }
    });
  });
   const select = document.getElementById('select-schwerpunkt');
  if (select) {
    select.setAttribute('aria-label', 'Behandlungsschwerpunkt auswählen');
  }
 const options = Array.from(select.querySelectorAll('option'));

  // Neues optgroup erstellen
  const optgroup = document.createElement('optgroup');
  optgroup.label = 'Schwerpunkte';

  // Alle Optionen hineinlegen
  options.forEach(opt => optgroup.appendChild(opt));

  // Select leeren und optgroup einsetzen
  select.innerHTML = '';
  select.appendChild(optgroup);
  */
}
accessibilityFix()