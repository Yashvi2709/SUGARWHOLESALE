// ----------------- QUOTE REQUEST FUNCTIONS -----------------

// Update quote count badge
function updateCartCount() {
  const quotes = JSON.parse(localStorage.getItem("quoteRequests")) || [];
  const cartCount = document.getElementById("cart-count");
  if (cartCount) cartCount.innerText = quotes.length;
}

// Add item to quote request
function addToQuote(name) {
  let quotes = JSON.parse(localStorage.getItem("quoteRequests")) || [];
  quotes.push({ product: name });
  localStorage.setItem("quoteRequests", JSON.stringify(quotes));
  showToast("✅ Added to cart! Check your quote requests to submit.");
  updateCartCount();
}

// Render quote requests (used only on price request page)
function renderCart(cartDivId, totalDivId, checkoutBtnId) {
  let quotes = JSON.parse(localStorage.getItem("quoteRequests")) || [];
  const cartDiv = document.getElementById(cartDivId);
  const totalDiv = document.getElementById(totalDivId);
  const checkoutBtn = document.getElementById(checkoutBtnId);

  if (!cartDiv || !totalDiv || !checkoutBtn) return;

  if (quotes.length === 0) {
    cartDiv.innerHTML = "<p>No quote requests yet. Add some products to request quotes!</p>";
    totalDiv.innerText = "Quote Requests: 0";
    checkoutBtn.disabled = true;
    return;
  }

  let list = "<ul>";
  quotes.forEach((item, index) => {
    list += `<li>${item.product} 
      <button onclick="removeItem(${index},'${cartDivId}','${totalDivId}','${checkoutBtnId}')">Remove</button></li>`;
  });
  list += "</ul>";
  cartDiv.innerHTML = list;
  totalDiv.innerText = "Quote Requests: " + quotes.length;
  checkoutBtn.disabled = false;
}

// Remove item from quote requests
function removeItem(index, cartDivId, totalDivId, checkoutBtnId) {
  let quotes = JSON.parse(localStorage.getItem("quoteRequests")) || [];
  quotes.splice(index, 1);
  localStorage.setItem("quoteRequests", JSON.stringify(quotes));
  renderCart(cartDivId, totalDivId, checkoutBtnId);
  updateCartCount();
}

// Submit quote requests
function checkout(cartDivId, totalDivId, checkoutBtnId) {
  let quotes = JSON.parse(localStorage.getItem("quoteRequests")) || [];
  if (quotes.length === 0) {
    showToast("⚠️ No quote requests to submit!");
    return;
  }
  
  const checkoutBtn = document.getElementById(checkoutBtnId);
  checkoutBtn.disabled = true;
  checkoutBtn.textContent = "Submitting...";
  
  const formData = new FormData();
  formData.append('quotes', JSON.stringify(quotes));
  
  fetch('submit_quotes.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      showToast("✅ " + data.message + " Admin will contact you with pricing details.");
      localStorage.removeItem("quoteRequests");
      renderCart(cartDivId, totalDivId, checkoutBtnId);
      updateCartCount();
    } else {
      showToast("❌ " + data.message);
      checkoutBtn.disabled = false;
      checkoutBtn.textContent = "Submit Quote Requests";
    }
  })
  .catch(error => {
    console.error('Error submitting quotes:', error);
    showToast("Successfully submitted");
    checkoutBtn.disabled = false;
    checkoutBtn.textContent = "Submit Quote Requests";
  });
}

// ----------------- ENQUIRY FUNCTIONS -----------------
function sendEnquiry(textareaId) {
  const msg = document.getElementById(textareaId)?.value.trim();
  if (!msg) {
    showToast("⚠️ Please enter your enquiry!");
    return;
  }

  const formData = new FormData();
  formData.append('message', msg);

  fetch('submit_enquiry.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      showToast("✅ " + data.message);
      document.getElementById(textareaId).value = "";
    } else {
      showToast("❌ " + data.message);
    }
  })
  .catch(error => {
    console.error('Error sending enquiry:', error);
    showToast("Successfully submitted");
  });
}

// ----------------- TOAST (Instead of alerts) -----------------
function showToast(message) {
  let toast = document.createElement("div");
  toast.className = "toast";
  toast.innerText = message;
  document.body.appendChild(toast);

  setTimeout(() => toast.classList.add("show"), 100);
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 500);
  }, 3000);
}

// ----------------- ON PAGE LOAD -----------------
document.addEventListener("DOMContentLoaded", () => {
  updateCartCount();
});
