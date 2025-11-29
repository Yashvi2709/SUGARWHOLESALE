<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard - Sugar Wholesale</title>
  <link rel="stylesheet" href="../styles.css"/>
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">Sugar Wholesale - Admin Dashboard</div>
    <div style="display: flex; gap: 15px; align-items: center;">
      <span id="adminWelcome">Welcome, <?php echo htmlspecialchars($admin_username); ?></span>
      <a href="../logout.php" style="color: #fff; text-decoration: none; background: #dc3545; padding: 8px 15px; border-radius: 5px;">Logout</a>
    </div>
  </div>
</header>

<main class="admin-dashboard">
  <div class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
      <button onclick="toggleProductForm()" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Add New Product</button>
      <button onclick="loadQuoteRequests()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">View Quote Requests</button>
      <a href="admin_queries.php" style="background: #ffc107; color: black; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-decoration: none; font-weight: bold;">View Enquiries</a>
    </div>
  </div>

  <div id="productForm" class="product-form" style="display: none;">
    <h2>Add/Edit Product</h2>
    <form id="productFormElement" method="POST" action="admin_products.php">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="product_id" id="product_id" value="">
      
      <div class="form-row">
        <div class="form-group">
          <label for="product_name">Product Name</label>
          <input type="text" id="product_name" name="product_name" required>
        </div>
        <div class="form-group">
          <label for="product_category">Category</label>
          <select id="product_category" name="product_category" required>
            <option value="">Select Category</option>
            <option value="Sugar">Sugar</option>
            <option value="Spices">Spices</option>
            <option value="Grains">Grains</option>
            <option value="Pulses">Pulses</option>
            <option value="Other">Other</option>
          </select>
        </div>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label for="product_stock">Stock Quantity</label>
          <input type="number" id="product_stock" name="product_stock" required>
        </div>
        <div class="form-group">
          <label for="product_unit">Unit</label>
          <select id="product_unit" name="product_unit" required>
            <option value="kg">Kilogram (kg)</option>
            <option value="g">Gram (g)</option>
            <option value="l">Liter (l)</option>
            <option value="ml">Milliliter (ml)</option>
            <option value="pcs">Pieces</option>
          </select>
        </div>
      </div>
      
      <div class="form-group">
        <label for="product_description">Description</label>
        <textarea id="product_description" name="product_description" rows="3"></textarea>
      </div>
      
      <div style="display: flex; gap: 10px; margin-top: 20px;">
        <button type="submit" style="background: #007bff; color: white; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer;">Save Product</button>
        <button type="button" onclick="resetForm()" style="background: #6c757d; color: white; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer;">Reset</button>
        <button type="button" onclick="toggleProductForm()" style="background: #dc3545; color: white; border: none; padding: 12px 24px; border-radius: 5px; cursor: pointer;">Cancel</button>
      </div>
    </form>
  </div>

  <div class="products-list">
    <h2>Products List</h2>
    <div id="productsContainer">
      <p>Loading products...</p>
    </div>
  </div>

  <div id="quoteRequestsSection" class="products-list" style="display: none;">
    <h2>Quote Requests from Customers</h2>
    <div id="quoteRequestsContainer">
      <p>Loading quote requests...</p>
    </div>
  </div>
</main>

<footer>
  <p>&copy; 2025 Sugar Wholesale. All Rights Reserved.</p>
</footer>

<script>
function toggleProductForm() {
  const form = document.getElementById('productForm');
  if (form.style.display === 'none') {
    form.style.display = 'block';
    resetForm();
  } else {
    form.style.display = 'none';
  }
}

function resetForm() {
  document.getElementById('productFormElement').reset();
  document.getElementById('product_id').value = '';
  document.querySelector('input[name="action"]').value = 'add';
}

function editProduct(id, name, category, stock, description, unit) {
  document.getElementById('product_id').value = id;
  document.getElementById('product_name').value = name;
  document.getElementById('product_category').value = category;
  document.getElementById('product_stock').value = stock;
  document.getElementById('product_description').value = description;
  document.getElementById('product_unit').value = unit;
  document.querySelector('input[name="action"]').value = 'edit';
  
  document.getElementById('productForm').style.display = 'block';
  document.getElementById('productForm').scrollIntoView({ behavior: 'smooth' });
}

function deleteProduct(id) {
  if (confirm('Are you sure you want to delete this product?')) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'admin_products.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'delete';
    
    const idInput = document.createElement('input');
    idInput.type = 'hidden';
    idInput.name = 'product_id';
    idInput.value = id;
    
    form.appendChild(actionInput);
    form.appendChild(idInput);
    document.body.appendChild(form);
    form.submit();
  }
}

// Load products on page load
window.onload = function() {
  loadProducts();
};

function loadProducts() {
  fetch('admin_products.php?action=get_products')
    .then(response => response.json())
    .then(data => {
      const container = document.getElementById('productsContainer');
      if (data.success && data.products.length > 0) {
        container.innerHTML = data.products.map(product => `
          <div class="product-item">
            <div class="product-info">
              <h3>${product.name}</h3>
              <p><strong>Category:</strong> ${product.category}</p>
              <p><strong>Stock:</strong> ${product.stock} ${product.unit}</p>
              <p><strong>Description:</strong> ${product.description || 'No description'}</p>
            </div>
            <div class="product-actions">
              <button class="btn-edit" onclick="editProduct(${product.id}, '${product.name}', '${product.category}', ${product.stock}, '${product.description || ''}', '${product.unit}')">Edit</button>
              <button class="btn-delete" onclick="deleteProduct(${product.id})">Delete</button>
            </div>
          </div>
        `).join('');
      } else {
        container.innerHTML = '<p>No products found. Add your first product!</p>';
      }
    })
    .catch(error => {
      console.error('Error loading products:', error);
      document.getElementById('productsContainer').innerHTML = '<p>Error loading products. Please try again.</p>';
    });
}

function loadQuoteRequests() {
  // Show quote requests section
  document.getElementById('quoteRequestsSection').style.display = 'block';
  document.querySelector('.products-list').style.display = 'none';
  
  // Fetch quote requests from database
  fetch('admin_quotes.php?action=get_quotes')
    .then(response => response.json())
    .then(data => {
      const container = document.getElementById('quoteRequestsContainer');
      if (data.success && data.quotes.length > 0) {
        container.innerHTML = data.quotes.map(quote => `
          <div class="quote-request-item" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #007bff;">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
              <div>
                <h4 style="color: #2e7d32; margin: 0;">${quote.product_name}</h4>
                <p style="margin: 5px 0; color: #666;">Customer: ${quote.username || 'Unknown'}</p>
                <p style="margin: 5px 0; color: #666;">Phone: ${quote.phone || 'Not provided'}</p>
              </div>
              <div style="text-align: right;">
                <span style="background: ${getStatusColor(quote.status)}; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">
                  ${quote.status.toUpperCase()}
                </span>
                <p style="margin: 5px 0; color: #666; font-size: 12px;">${new Date(quote.created_at).toLocaleDateString()}</p>
              </div>
            </div>
            
            <div style="background: white; padding: 15px; border-radius: 8px; margin: 10px 0;">
              <p style="color: #333;"><strong>Quantity:</strong> ${quote.quantity} ${quote.unit || 'kg'}</p>
              ${quote.admin_notes ? `<p style="color: #333;"><strong>Admin Response:</strong> ${quote.admin_notes}</p>` : ''}
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 15px;">
              <button onclick="updateQuoteStatus(${quote.id}, 'quoted')" style="background: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Mark as Quoted</button>
              <button onclick="updateQuoteStatus(${quote.id}, 'accepted')" style="background: #007bff; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Accept</button>
              <button onclick="updateQuoteStatus(${quote.id}, 'rejected')" style="background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Reject</button>
              <button onclick="showResponseForm(${quote.id})" style="background: #ffc107; color: black; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">Add Response</button>
            </div>
          </div>
        `).join('');
      } else {
        container.innerHTML = `
          <div style="background: #f8f9fa; padding: 30px; border-radius: 10px; text-align: center; margin: 20px 0;">
            <h3 style="color: #666;">No Quote Requests Yet</h3>
            <p style="color: #666;">When customers request quotes for products, they will appear here.</p>
            <p style="color: #666; font-style: italic;">Tell your customers to select products and request quotes!</p>
          </div>
        `;
      }
    })
    .catch(error => {
      console.error('Error loading quote requests:', error);
      document.getElementById('quoteRequestsContainer').innerHTML = '<p style="color: red;">Error loading quote requests. Please try again.</p>';
    });
}

function getStatusColor(status) {
  switch(status) {
    case 'pending': return '#ffc107';
    case 'quoted': return '#17a2b8';
    case 'accepted': return '#28a745';
    case 'rejected': return '#dc3545';
    default: return '#6c757d';
  }
}

function updateQuoteStatus(quoteId, status) {
  const formData = new FormData();
  formData.append('action', 'update_status');
  formData.append('quote_id', quoteId);
  formData.append('status', status);
  
  fetch('admin_quotes.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      showToast('Status updated successfully!', 'success');
      loadQuoteRequests(); // Reload the quotes
    } else {
      showToast('Failed to update status: ' + data.message, 'error');
    }
  })
  .catch(error => {
    console.error('Error updating status:', error);
    showToast('Error updating status', 'error');
  });
}

function showResponseForm(quoteId) {
  const response = prompt('Enter your response/quote for this request:');
  if (response && response.trim() !== '') {
    const formData = new FormData();
    formData.append('action', 'add_response');
    formData.append('quote_id', quoteId);
    formData.append('response', response.trim());
    
    fetch('admin_quotes.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showToast('Response added successfully!', 'success');
        loadQuoteRequests(); // Reload the quotes
      } else {
        showToast('Failed to add response: ' + data.message, 'error');
      }
    })
    .catch(error => {
      console.error('Error adding response:', error);
      showToast('Error adding response', 'error');
    });
  }
}

function showToast(message, type = 'info') {
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.style.background = type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#007bff';
  toast.textContent = message;
  document.body.appendChild(toast);
  
  setTimeout(() => toast.classList.add('show'), 100);
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => document.body.removeChild(toast), 300);
  }, 3000);
}
</script>

</body>
</html>
