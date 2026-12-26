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

const fuelTypeSelect = document.getElementById("fuelType");
const quantityInput = document.getElementById("quantity");
const paymentMethodSelect = document.getElementById("paymentMethod");
const cashPaymentSection = document.getElementById("cashPaymentSection");
const mobilePaymentSection = document.getElementById("mobilePaymentSection");
const cashGivenInput = document.getElementById("cashGiven");
const changeAmountDisplay = document.getElementById("changeAmountDisplay");
const cashStatusMessage = document.getElementById("cashStatusMessage");
const paymentNumberLabel = document.getElementById("paymentNumberLabel");
const paymentNumberInput = document.getElementById("paymentNumber");

function getRequiredAmount() {
  const selectedOption = fuelTypeSelect.options[fuelTypeSelect.selectedIndex];
  const unitPrice = parseFloat(selectedOption.dataset.price);
  const qty = parseFloat(quantityInput.value);
  if (isNaN(qty) || qty < 0) {
    return 0;
  }
  return unitPrice * qty;
}

function updateChange() {
  const rawGiven = cashGivenInput.value.trim();
  if (rawGiven === "") {
    changeAmountDisplay.value = "0.00";
    cashStatusMessage.textContent = "";
    cashStatusMessage.style.color = "";
    return;
  }

  const given = parseFloat(rawGiven);
  if (isNaN(given) || given < 0) {
    changeAmountDisplay.value = "0.00";
    cashStatusMessage.textContent = "Enter a valid cash amount.";
    cashStatusMessage.style.color = "#a94442";
    return;
  }

  const total = getRequiredAmount();
  const change = given - total;
  if (change < 0) {
    changeAmountDisplay.value = "0.00";
    cashStatusMessage.textContent =
      "Insufficient cash! Short by " + Math.abs(change).toFixed(2) + " BDT.";
    cashStatusMessage.style.color = "#a94442";
  } else {
    changeAmountDisplay.value = change.toFixed(2);
    cashStatusMessage.textContent =
      total > 0 ? "Change to return: " + change.toFixed(2) + " BDT." : "";
    cashStatusMessage.style.color = "#47734b";
  }
}

function togglePaymentFields() {
  const method = paymentMethodSelect.value;
  if (method === "Cash") {
    cashPaymentSection.style.display = "block";
    mobilePaymentSection.style.display = "none";
    cashGivenInput.required = true;
    paymentNumberInput.required = false;
  } else {
    cashPaymentSection.style.display = "none";
    mobilePaymentSection.style.display = "block";
    paymentNumberLabel.textContent = method + " Number (Sent From)";
    cashGivenInput.required = false;
    paymentNumberInput.required = true;
  }

  updateChange();
}

fuelTypeSelect.addEventListener("change", updateChange);
quantityInput.addEventListener("input", updateChange);
cashGivenInput.addEventListener("input", updateChange);
paymentMethodSelect.addEventListener("change", togglePaymentFields);
togglePaymentFields();

const activePage = document.body.dataset.activePage;
if (activePage) {
  const activeButton = document.querySelector('.nav-link[data-page="' + activePage + '"]');
  if (activeButton) {
    activeButton.click();
  }
}

window.history.replaceState(null, "", window.location.href);
