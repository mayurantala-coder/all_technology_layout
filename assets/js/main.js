function scrollToSectionById(sectionId) {
  const section = document.getElementById(sectionId);
  if (section) {
    section.scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

function closeOffcanvasAndScroll(sectionId) {
  const offcanvasEl = document.getElementById("offcanvasNavbar");
  if (offcanvasEl && window.bootstrap?.Offcanvas) {
    const instance = window.bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
    instance.hide();
  }
  setTimeout(() => {
    scrollToSectionById(sectionId);
  }, 250);
}

document.addEventListener("DOMContentLoaded", () => {
  const topLinks = document.querySelectorAll("[data-scroll-top='true']");
  topLinks.forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  });

  const sectionLinks = document.querySelectorAll("[data-scroll-target]");
  sectionLinks.forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      const sectionId = el.getAttribute("data-scroll-target");
      if (sectionId) {
        scrollToSectionById(sectionId);
      }
    });
  });

  const offcanvasLinks = document.querySelectorAll("[data-offcanvas-scroll-target]");
  offcanvasLinks.forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      const sectionId = el.getAttribute("data-offcanvas-scroll-target");
      if (sectionId) {
        closeOffcanvasAndScroll(sectionId);
      }
    });
  });
});
