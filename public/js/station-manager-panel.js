const navButtons = document.querySelectorAll(".nav-link");
const pages = document.querySelectorAll(".page");

navButtons.forEach(function (button) {
  button.addEventListener("click", function () {
    pages.forEach(function (page) {
      page.classList.remove("active-page");
    });

    navButtons.forEach(function (nav) {
      nav.classList.remove("active");
    });

    document.getElementById(button.dataset.page).classList.add("active-page");

    button.classList.add("active");
  });
});

const activeButton = document.querySelector(
  '.nav-link[data-page="' + document.body.dataset.activePage + '"]'
);
if (activeButton) {
  activeButton.click();
}

window.history.replaceState(null, "", window.location.href);
