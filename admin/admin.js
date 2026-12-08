const dashboardButton = document.getElementById("dashboardButton");
const addManagerButton = document.getElementById("addManagerButton");
const fuelTypesButton = document.getElementById("fuelTypesButton");
const transactionMonitorButton = document.getElementById("transactionMonitorButton");
const complaintsButton = document.getElementById("complaintsButton");
const logoutButton = document.getElementById("logoutBtn");

dashboardButton.onclick = function () {
  document.getElementById("dashboard").hidden = false;
  document.getElementById("add-manager").hidden = true;
  document.getElementById("complaints").hidden = true;
  document.getElementById("fuel-types").hidden = true;
  document.getElementById("transaction-monitor").hidden = true;
};

addManagerButton.onclick = function () {
  document.getElementById("dashboard").hidden = true;
  document.getElementById("add-manager").hidden = false;
  document.getElementById("complaints").hidden = true;
  document.getElementById("fuel-types").hidden = true;
  document.getElementById("transaction-monitor").hidden = true;
};


complaintsButton.onclick = function () {
  document.getElementById("dashboard").hidden = true;
  document.getElementById("add-manager").hidden = true;
  document.getElementById("complaints").hidden = false;
  document.getElementById("fuel-types").hidden = true;
  document.getElementById("transaction-monitor").hidden = true;

};


fuelTypesButton.onclick = function () {
  document.getElementById("dashboard").hidden = true;
  document.getElementById("add-manager").hidden = true;
  document.getElementById("complaints").hidden = true;
  document.getElementById("fuel-types").hidden = false;
  document.getElementById("transaction-monitor").hidden = true;
};

transactionMonitorButton.onclick = function () {
  document.getElementById("dashboard").hidden = true;
  document.getElementById("add-manager").hidden = true;
  document.getElementById("complaints").hidden = true;
  document.getElementById("fuel-types").hidden = true;
  document.getElementById("transaction-monitor").hidden = false;
};

logoutButton.onclick = function () {
  if (confirm("Are you sure to logout?")) {
    alert("Logout successfully");
  }
};

function showDashboard() {
  document.getElementById("totalUsers").textContent = "0";
  document.getElementById("totalTransactions").textContent = "0";
}

const addManagerForm = document.getElementById("addManagerForm");
const addManagerMessage = document.getElementById("addManagerMessage");

addManagerForm.addEventListener("submit", function (event) {
  event.preventDefault();

  addManagerMessage.textContent = "Manager added successfully.";
  addManagerForm.reset();
});


const fuelTypeForm = document.getElementById("fuelTypeForm");

fuelTypeForm.addEventListener("submit", function (event) {
  event.preventDefault();

  const item = document.createElement("p");
  item.textContent =
    document.getElementById("fuelName").value.trim() +
    " - " +
    document.getElementById("fuelPrice").value +
    " per liter";

  document.getElementById("fuelTypesList").appendChild(item);
  fuelTypeForm.reset();
});

showDashboard();