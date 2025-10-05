const houseType = document.getElementById("houseType");
const rentalFields = document.getElementById("rentalFields");
const hasEmi = document.getElementById("hasEmi");
const emiSection = document.getElementById("emiSection");
const emiCountInput = document.getElementById("emiCount");
const emiDetails = document.getElementById("emiDetails");

houseType.addEventListener("change", () => {
  rentalFields.classList.toggle("hidden", houseType.value !== "rental");
  if (houseType.value !== "rental") {
    emiDetails.innerHTML = "";
  }
});

hasEmi.addEventListener("change", () => {
  const has = hasEmi.value === "yes";
  emiSection.classList.toggle("hidden", !has);
  if (!has) {
    emiDetails.innerHTML = "";
    emiCountInput.value = "";
  }
});

emiCountInput.addEventListener("input", () => {
  const count = parseInt(emiCountInput.value) || 0;
  emiDetails.innerHTML = "";
  for (let i = 1; i <= count; i++) {
    const div = document.createElement("div");
    div.classList.add("emi-entry");
    div.innerHTML = `
    <label>EMI ${i} Amount</label>
    <input type="number" name="emiAmount${i}" min="0" required />

    <label>EMI ${i} Date</label>
    <input type="date" name="emiDate${i}" required />

    <label>EMI ${i} Duration (months)</label>
    <input type="number" name="emiDuration${i}" min="1" required />
  `;
    emiDetails.appendChild(div);
  }
});

document.getElementById("moneyForm").addEventListener("submit", (e) => {
  e.preventDefault();
  const data = new FormData(e.target);
  const formObject = {};
  data.forEach((value, key) => (formObject[key] = value));
  console.log("Submitted Data:", formObject);
  alert("Form submitted! Check console for data structure.");
  // You can send formObject via AJAX/fetch to your backend here
});

const expensesContainer = document.getElementById("expensesContainer");
const addExpenseBtn = document.getElementById("addExpenseBtn");
let expenseCount = 0;

addExpenseBtn.addEventListener("click", () => {
  expenseCount++;
  const div = document.createElement("div");
  div.classList.add("expense-entry");
  div.innerHTML = `
    <label>Expense ${expenseCount} Type</label>
    <input type="text" name="expenseType${expenseCount}" required />

    <label>Expense ${expenseCount} Amount</label>
    <input type="number" name="expenseAmount${expenseCount}" min="0" required />

    <hr/>
  `;
  expensesContainer.appendChild(div);
});
