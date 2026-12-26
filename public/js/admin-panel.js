const dashboardButton = document.getElementById("dashboardButton");
const addManagerButton = document.getElementById("addManagerButton");
const fuelTypesButton = document.getElementById("fuelTypesButton");
const transactionMonitorButton = document.getElementById("transactionMonitorButton");
const complaintsButton = document.getElementById("complaintsButton");

function showAdminSection(sectionId) {
  const target = document.getElementById(sectionId);
  if (!target) {
    return;
  }

  document.getElementById("dashboard").hidden = true;
  document.getElementById("add-manager").hidden = true;
  document.getElementById("complaints").hidden = true;
  document.getElementById("fuel-types").hidden = true;
  document.getElementById("transaction-monitor").hidden = true;

  target.hidden = false;
}

dashboardButton.onclick = function () {
  showAdminSection("dashboard");
};

addManagerButton.onclick = function () {
  showAdminSection("add-manager");
};

complaintsButton.onclick = function () {
  showAdminSection("complaints");
};

fuelTypesButton.onclick = function () {
  showAdminSection("fuel-types");
};

transactionMonitorButton.onclick = function () {
  showAdminSection("transaction-monitor");
};

const activePage = document.body.dataset.activePage;
if (activePage) {
  showAdminSection(activePage);
}

window.history.replaceState(null, "", window.location.href);
