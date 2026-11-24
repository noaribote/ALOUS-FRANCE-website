document.addEventListener("DOMContentLoaded", function() {

  (function() {
      const lastExecKey = "lastExecutionTime";
      const now = new Date();
      const lastExecString = localStorage.getItem(lastExecKey);
      let delay = 3000;
      if (lastExecString) {
          const lastExec = new Date(lastExecString);
          const diffMs = now - lastExec;
          const diffHours = diffMs / (1000 * 60 * 60);
          if (diffHours < 1) {
              delay = 1;
          }
      }
      setTimeout(function() {
          const element = document.getElementById("section_loading");
          const elementsecond = document.getElementById("section_loaded");
          if (element && elementsecond) {
              element.style.display = "none";
              elementsecond.style.display = "block";
          }
          localStorage.setItem(lastExecKey, now.toISOString());
      }, delay);
  })();



    // scroll animation 00 NAVBAR Appear (searchfunct)
    const navbar001 = document.getElementById('navbar-001');
    const navbar002 = document.getElementById('navbar-002');
    const thresholdNAV = 600;
    let tickingNAV = false;
    let manualOpen = false;
    let lastScrollY = window.scrollY;
    function handleScroll() {
      const scY = window.scrollY ?? window.pageYOffset ?? document.documentElement.scrollTop;
      const isScrollingDown = scY > lastScrollY;
      const isScrollingUp = scY < lastScrollY;
      if (manualOpen) {
        if (isScrollingUp) {
          lastScrollY = scY;
          return;
        }
        if (isScrollingDown) {
          manualOpen = false;
        }
      }
      if (scY >= thresholdNAV) {
        navbar001.classList.add('navNOTdisplayed');
        navbar002.classList.add('navdisplayedAGAIN');
      } else {
        navbar001.classList.remove('navNOTdisplayed');
        if (scY >= thresholdNAV) {
          navbar001.classList.add('DOMchargedAnimat');
        }
        navbar002.classList.remove('navdisplayedAGAIN');
      }
      lastScrollY = scY;
    }
    window.addEventListener('scroll', () => {
      if (!tickingNAV) {
        window.requestAnimationFrame(() => {
          handleScroll();
          tickingNAV = false;
        });
        tickingNAV = true;
      }
    });
    const initialScrollNAV = window.scrollY;
    if (initialScrollNAV >= thresholdNAV) {
      navbar001.classList.add('navNOTdisplayed');
      navbar002.classList.add('navdisplayedAGAIN');
    }



    // navbar002 button to display navbar001 (searchfunct)
    const nv000BTN = document.getElementById("nv000BTN");
    nv000BTN.addEventListener("click", () => {
      manualOpen = true;
      navbar001.classList.remove('navNOTdisplayed');
      navbar001.classList.add('navdisplayed');
      navbar002.classList.remove('navdisplayedAGAIN');
      navbar002.classList.add('navNOTdisplayed');
    });



    // scroll animation 01 GRID (searchfunct)
    const GRIDelement = document.getElementById('content_div_for_GRID');
    const threshold = 100;
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          const scY = window.scrollY ?? window.pageYOffset ?? document.documentElement.scrollTop;
          if (scY >= threshold) {
            GRIDelement.classList.add('visibleBlock018');
          } else {
            GRIDelement.classList.remove('visibleBlock018');
          }
          ticking = false;
        });
        ticking = true;
      }
    });
    const initialScroll = window.scrollY ?? window.pageYOffset ?? document.documentElement.scrollTop;
    if (initialScroll >= threshold) GRIDelement.classList.add('visibleBlock018');


    // Scroll dynamique (searchfunct)
    const imgTxt = document.getElementById('ImgTxt');
    window.addEventListener('scroll', () => {
      const scrollY = window.scrollY;
      const root = document.documentElement;
      const how120var = parseFloat(getComputedStyle(root).getPropertyValue('--how120').trim());
      const newMarginTop = Math.max(-600, how120var - scrollY / 4);
      imgTxt.style.marginTop = `${newMarginTop}px`;
    });



  if (window.innerWidth <= 319) {
      document.getElementById("ResponsiveTextCGU").innerHTML = "CGU";
      document.getElementById("ResponsiveTextCGV").innerHTML = "CGV";
  }

  if (window.innerWidth <= 865) {
      document.getElementById("TelResponsiveMethode").innerHTML = "<a href='tel:+33611270226'>0611 270 226</a>"
  } else {
    document.getElementById("TelResponsiveMethode").innerHTML = "0611 270 226";
  }


});












// connexion button (searchfunct)
function ouvrirCO() {
  const modalCO = document.getElementById("modalop");
  modalCO.style.display = "block";
  document.getElementById("openBTN").style.pointerEvents = "none";
  document.getElementById("closeBTN").style.display = "block";
  
  const spanCO = document.getElementsByClassName("close")[0];
  spanCO.onclick = function() {

      modalCO.classList.replace("animationCLS1", "animationCLS2");
      setTimeout(() => {
        document.getElementById("closeBTN").style.display = "none";
        document.getElementById("openBTN").style.pointerEvents = "all";
        modalCO.classList.replace("animationCLS2", "animationCLS1");
        modalCO.style.display = "none";
      }, 300);

  }
  // window.onclick = function(event) {
  //     if (event.target == modalCO) {
  //         modalCO.style.display = "none";
  //     }
  // }
}


// navbar (responsive) (searchfunct)
function ouvrirModal() {
  const modal = document.getElementById("nav3");
  const body = document.body;
  modal.style.display = "block";
  body.style.overflowY = "hidden";
  const span = document.getElementsByClassName("close")[0];
  span.onclick = function() {
      modal.style.display = "none";
      body.style.overflowY = "auto";
  }
  // window.onclick = function(event) {
  //     if (event.target == modal) {
  //         modal.style.display = "none";
  //         body.style.overflowY = "auto";
  //     }
  // }
}



// Ouvre navbar responsive (searchfunct)
function ResponsiveNavbarToggle() {
  const background_modal = document.getElementById("ModalResponsiveTracedArea");
  const modal = document.getElementById("ModalResponsive");
  const body = document.body;
  background_modal.style.display = "block";
  modal.style.display = "flex";
  body.style.overflowY = "hidden";
  const span = document.getElementById("CloseResponsive");
  span.onclick = function() {
    modal.style.animation = "navbar_disappear 0.4s forwards"
    background_modal.style.display = "none";
    setTimeout(() => {
      modal.style.display = "none";
      modal.style.animation = "navbar_appear 0.5s forwards"
    }, 400);
    body.style.overflowY = "auto";
  }
  window.onclick = function(event) {
    if (event.target == background_modal) {
      modal.style.animation = "navbar_disappear 0.4s forwards"
      background_modal.style.display = "none";
      setTimeout(() => {
        modal.style.display = "none";
        modal.style.animation = "navbar_appear 0.5s forwards"
      }, 400);
      body.style.overflowY = "auto";
    }
  }
}



// Navigation dynamique (searchfunct)
function ToCloseNAVBARelts() {
  document.getElementById("ModalResponsiveTracedArea").style.display = "none";
  document.getElementById("ModalResponsive").style.display = "none";
  document.body.style.overflowY = "auto";
}

function ToDisplayNewsContent() {
  //   fetch('db/html/articles/welcome.php')
  //   .then(response => response.text())
  //   .then(data => {
  //       document.getElementById('news-container').innerHTML = data;
  //   }
  // );
    fetch('db/html/source/news-content.php')
    .then(response => response.text())
    .then(data => {
        document.getElementById('news-container').innerHTML = data;
    }
  );
}

function ToSelectByNameInputCHECKBOX() {
  document.querySelectorAll('.ChckCardBox').forEach(item => {
      item.addEventListener('click', function(e) {
          if (e.target.tagName !== 'INPUT') {
              const checkbox = this.querySelector('input[type="checkbox"]');
              checkbox.checked = !checkbox.checked;
              checkbox.dispatchEvent(new Event('change'));
          }
      });
  });
}

function navigateTo(page) {
    const newUrl = `/index?page=${page}`;
    history.pushState({ page }, '', newUrl);

    fetch(`db/html/${page}.php`)
      .then(res => {
        if (!res.ok) throw new Error('FIRST: Page introuvable');
        return res.text();
      })
      .then(html => {
        document.getElementById('content').innerHTML = html;
  
        const context = page.charAt(0).toUpperCase() + page.slice(1);

        if (context === "Home") {
          window.scrollTo(0, 0); if (window.innerWidth <= 865) { ToCloseNAVBARelts() }          
        }
        else if (context === "Developers") {
          window.scrollTo(0, 0); if (window.innerWidth <= 865) { ToCloseNAVBARelts() }
        }
        // else if (context === "Estimate") {
        //   window.scrollTo(0, 0);
        //   ToSelectByNameInputCHECKBOX();
        //   if (window.innerWidth <= 865) { ToCloseNAVBARelts(); }
        // }
        else if (context === "News") {
          window.scrollTo(0, 0);
          ToDisplayNewsContent();
          if (window.innerWidth <= 865) { ToCloseNAVBARelts() }
        }
        else if (context === "Services") {
          window.scrollTo(0, 0); if (window.innerWidth <= 865) { ToCloseNAVBARelts() }
          initPrices(); applyDisplay(localStorage.getItem("affichage") || "HT");
          infoBullsetupSTART();
        }
        else if (context === "User") {
          window.scrollTo(0, 0); if (window.innerWidth <= 865) { ToCloseNAVBARelts() }
        }
        else if (context === "Forgot" || context === "Reset") {
          window.scrollTo(0, 0); if (window.innerWidth <= 865) { ToCloseNAVBARelts() }
        }
        else if (context === "Works") {
          window.scrollTo(0, 0); if (window.innerWidth <= 865) { ToCloseNAVBARelts() }
          initPrices(); applyDisplay(localStorage.getItem("affichage") || "HT");
          infoBullsetupSTART();
        }

      })
  }
  document.addEventListener('DOMContentLoaded', () => {


    // Debut boutons estimate.php box.focus -> valid input (searchfunct)
    ToSelectByNameInputCHECKBOX();
    // fin

    // Debut prise de date (searchfunct)
    document.querySelectorAll(".anneeACTUELd").forEach(classe => {
      classe.textContent = new Date().getFullYear();
    });
    // fin


    document.querySelectorAll('a.nav-link[data-page]').forEach(link => {
      link.addEventListener('click', event => {
        event.preventDefault();
        const page = link.dataset.page;
        navigateTo(page); }); });


    document.querySelectorAll('button.ToFunctionTitleName[data-page]').forEach(link => {
      link.addEventListener('click', event => {
        event.preventDefault();
        const page = link.dataset.page;
        window.location.href = 'index?page=' + page;
      });
    });


  });
  window.onpopstate = function (event) {
  if (event.state && event.state.page) {
    fetch(`db/html/${event.state.page}.php`)
      .then(res => res.text())
      .then(html => {
        document.getElementById('content').innerHTML = html;
      });
  }
};
