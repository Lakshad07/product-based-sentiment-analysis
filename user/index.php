<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PBSA | Index</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="styles.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    html { scroll-behavior: smooth; }
    body { background-color: white; }
    .card-body img { transition: transform 0.2s ease; }
    .card-body img:hover { transform: scale(1.05); }
    .carousel-caption h5 { font-size: 1.5rem; }
    .carousel-caption { bottom: 0; }
    .sticky-sort-bar {
      position: sticky;
      top: 70px;
      z-index: 1020;
      background-color: white;
      padding: 10px 15px;
      border-bottom: 1px solid #ddd;
    }

    /* Sidebar Styling (Non-sticky and white background) */
    .sidebar-custom {
      background-color: white;
      border-right: 2px solid #ddd;
      padding: 15px;
    }

    .sidebar-custom .list-group-item {
      background-color: transparent;
      border: none;
    }

    .sidebar-custom .list-group-item:hover {
      background-color: #007bff;
      color: white;
    }
  </style>
</head>
<body>

<!-- Toggle Sidebar Button -->
<div class="container mt-3 d-md-none">
  <button class="btn btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-expanded="false" aria-controls="sidebarMenu">
    ☰ Categories
  </button>
</div>

<?php
include '../inc/price_config.php';

$host = "localhost";
$user = "swetha";
$password = "password";
$database = "pbsa";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM mytable";
$result = $conn->query($sql);

$products = [];
$groupedProducts = [
  "men's clothing" => [],
  "women's clothing" => [],
  "electronics" => [],
  "jewelery" => []
];

while ($row = $result->fetch_assoc()) {
  $products[] = $row;
  $cat = strtolower($row['category']);
  if (isset($groupedProducts[$cat])) {
    $groupedProducts[$cat][] = $row;
  }
}

$carouselItems = array_slice($products, 0, 3);

$categoryTitles = [
  "men's clothing" => "Men's Clothing",
  "women's clothing" => "Women's Clothing",
  "electronics" => "Electronics",
  "jewelery" => "Jewelry"
];

$categoryIds = [
  "men's clothing" => "mens-clothing",
  "women's clothing" => "womens-clothing",
  "electronics" => "electronics",
  "jewelery" => "jewelery"
];

$bgColors = [
  "men's clothing" => "bg-primary",
  "women's clothing" => "bg-danger",
  "electronics" => "bg-warning text-dark",
  "jewelery" => "bg-success"
];
?>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark px-3 sticky-top">
  <a class="navbar-brand fw-bold text-white" href="index.php">PBSA</a>
  <ul class="nav text-white ms-auto">
    <li class="nav-item"><a class="nav-link text-white" href="home.php">Home</a></li>
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">Categories</a>
      <ul class="dropdown-menu">
        <?php foreach ($categoryTitles as $key => $label): ?>
          <li><a class="dropdown-item" href="#<?php echo $categoryIds[$key]; ?>"><?php echo $label; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </li>
    <li class="nav-item"><a class="nav-link text-white" href="cart.php">Cart</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="recommendations.php">Recommended for You</a></li>
    <li class="nav-item"><a class="nav-link text-white" href="../login/logout.php">Logout</a></li>
  </ul>
</nav>

<!-- Carousel -->
<div id="carouselBanner" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php foreach ($carouselItems as $index => $item): ?>
    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
      <img src="<?php echo $item['image']; ?>" class="d-block w-100" style="height: 500px; object-fit: contain;" alt="Banner Image">
      <div class="carousel-caption d-none d-md-block w-100 position-absolute start-0 bottom-0 bg-dark bg-opacity-50 text-center py-3">
        <h5 class="text-white fw-bold"><?php echo htmlspecialchars($item['title']); ?></h5>
        <p class="text-light mb-1">Starting at ₹99</p>
        <p class="text-warning fw-semibold">Top Brands | Budget Friendly</p>
        <a href="product.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">Shop Now</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- Sidebar and Products -->
<div class="container-fluid mt-4">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 mb-4">
      <h3>Categories</h3>
      <div class="collapse d-md-block" id="sidebarMenu">
        <div class="list-group sidebar-custom">
          <?php foreach ($categoryTitles as $key => $label): ?>
            <a href="#<?php echo $categoryIds[$key]; ?>" class="list-group-item list-group-item-action"><?php echo $label; ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Product Grid -->
    <div class="col-md-9">
      <?php foreach ($groupedProducts as $category => $items): ?>
      <div class="mb-5" id="<?php echo $categoryIds[$category]; ?>">
        <div class="sticky-sort-bar d-flex justify-content-between align-items-center flex-wrap">
          <h4 class="fw-bold mb-0"><?php echo $categoryTitles[$category]; ?></h4>
          <div class="d-flex align-items-center mt-2 mt-md-0">
          <?php if ($category === "men's clothing"): ?>
          <div class="input-group input-group-sm me-3" style="width: auto;">
            <span class="input-group-text bg-white border-end-0" id="search-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.442 1.398a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/>
              </svg>
            </span>
            <input
              type="search"
              class="form-control product-search-input"
              placeholder="Search products..."
              aria-label="Search products"
              aria-describedby="search-icon"
              data-target=".product-card" />
          </div>
          <label for="sortSelect-<?php echo $categoryIds[$category]; ?>" class="me-2 mb-0">Sort by:</label>
          <select class="form-select form-select-sm w-auto sort-select" data-target="#<?php echo $categoryIds[$category]; ?> .row-cols-1" id="sortSelect-<?php echo $categoryIds[$category]; ?>">
            <option value="default">Default</option>
            <option value="low-high">Price: Low to High</option>
            <option value="high-low">Price: High to Low</option>
          </select>
          <?php endif; ?>
        </div>
      </div>

        <div class="card mt-2">
          <div class="card-header <?php echo $bgColors[$category]; ?> text-white fw-bold">
            <?php echo $categoryTitles[$category]; ?>
          </div>
          <div class="card-body">
            <div class="row row-cols-1 row-cols-md-2 g-4">
              <?php foreach ($items as $product): 
                $actualPrice = round($product['price'] * ACTUAL_PRICE_MULTIPLIER);
                $discountPrice = round($product['price'] * DISCOUNT_PRICE_MULTIPLIER);
              ?>
              <div class="col">
              <div class="card h-100 text-center position-relative product-card">
                  <span class="badge bg-danger position-absolute top-0 end-0 m-2">20% OFF</span>
                  <img src="<?php echo $product['image']; ?>" class="card-img-top p-3" alt="<?php echo htmlspecialchars($product['title']); ?>" style="height: 200px; object-fit: contain;">
                  <div class="card-body">
                    <h6 class="card-title small"><?php echo htmlspecialchars($product['title']); ?></h6>
                    <p class="card-text small">
                      <span class="text-muted text-decoration-line-through">₹<?php echo $actualPrice; ?></span>
                      <span class="fw-bold text-danger ms-2">₹<?php echo $discountPrice; ?></span>
                    </p>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Floating Chatbot Icon -->
<div id="chatbot-toggle" style="
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 60px;
  height: 60px;
  background-color: #343a40;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  cursor: pointer;
  z-index: 10000;
  box-shadow: 0 6px 16px rgba(0,0,0,0.3);
" onclick="toggleChatbot()">💬</div>

<!-- Chatbot Container (initially hidden) -->
<div id="chatbot-container" style="
  position: fixed;
  bottom: 90px;
  right: 20px;
  width: 320px;
  max-width: 90vw;
  z-index: 9999;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  display: none;
  flex-direction: column;
  height: 400px;
  transition: all 0.3s ease-in-out;
">
  <div style="
    background: #343a40;
    color: #fff;
    padding: 14px 16px;
    font-weight: 700;
    font-size: 1.1rem;
    border-radius: 12px 12px 0 0;
    user-select: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
  ">
    <span>PBSA Chatbot</span>
    <button id="chatbot-close" style="
      background: transparent;
      border: none;
      color: white;
      font-size: 20px;
      cursor: pointer;
      line-height: 1;
      padding: 0;
    " aria-label="Close chatbot">&times;</button>
  </div>
  <div id="chatbox" style="
    flex-grow: 1;
    padding: 12px 14px;
    overflow-y: auto;
    background: #f8f9fa;
    font-size: 14px;
    line-height: 1.4;
    border-left: 1px solid #ccc;
    border-right: 1px solid #ccc;
    border-bottom: 1px solid #ccc;
  "></div>
  <div style="
    display: flex;
    border-top: 1px solid #ccc;
    background: #fff;
    padding: 10px 12px;
    gap: 8px;
  ">
    <input type="text" id="userInput" placeholder="Ask a question..." autocomplete="off" style="
      flex-grow: 1;
      padding: 10px 14px;
      border: 1px solid #ccc;
      border-radius: 20px;
      font-size: 14px;
      outline-offset: 2px;
      transition: border-color 0.3s ease;
    " onfocus="this.style.borderColor='#343a40'" onblur="this.style.borderColor='#ccc'" />
    <button id="sendBtn" style="
      background: #343a40;
      color: white;
      border: none;
      border-radius: 20px;
      padding: 0 20px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
      user-select: none;
    " onmouseover="this.style.background='#23272b'" onmouseout="this.style.background='#343a40'">Send</button>
  </div>
</div>

<script>
// Toggle chat visibility
function toggleChatbot() {
  const container = document.getElementById("chatbot-container");
  container.style.display = (container.style.display === "flex") ? "none" : "flex";
}

// Chatbot logic
const input = document.getElementById("userInput");
const chatbox = document.getElementById("chatbox");
const sendBtn = document.getElementById("sendBtn");

function appendMessage(sender, message) {
    const div = document.createElement('div');
    div.style.marginBottom = '10px';
    div.style.padding = '8px 12px';
    div.style.borderRadius = '12px';
    
    if (sender === "You") {
        div.style.background = '#e3f2fd';
        div.style.marginLeft = 'auto';
        div.style.maxWidth = '80%';
    } else {
        div.style.background = '#f1f1f1';
        div.style.marginRight = 'auto';
        div.style.maxWidth = '80%';
    }
    
    div.innerHTML = `<strong>${sender}:</strong> ${message}`;
    chatbox.appendChild(div);
    chatbox.scrollTop = chatbox.scrollHeight;
}

async function sendChat() {
    const message = input.value.trim();
    if (!message) return;

    appendMessage("You", message);
    input.value = '';
    input.disabled = true;
    sendBtn.disabled = true;

    // Typing indicator
    const typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.style.marginBottom = '10px';
    typingDiv.style.padding = '8px 12px';
    typingDiv.style.background = '#f1f1f1';
    typingDiv.style.marginRight = 'auto';
    typingDiv.style.maxWidth = '80%';
    typingDiv.innerHTML = '<strong>PBSA:</strong> <em>Typing...</em>';
    chatbox.appendChild(typingDiv);
    chatbox.scrollTop = chatbox.scrollHeight;

    try {
        const response = await fetch('chatbot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message })
        });
        
        if (!response.ok) throw new Error('Network response was not ok');
        
        const result = await response.json();
        
        chatbox.removeChild(typingDiv);
        
        if (result.reply) {
            appendMessage("PBSA", result.reply);
        } else {
            appendMessage("PBSA", "Sorry, I didn't get that. Could you rephrase?");
        }
    } catch (error) {
        console.error('Error:', error);
        chatbox.removeChild(typingDiv);
        appendMessage("PBSA", "Sorry, I'm having trouble responding. Please try again later.");
    } finally {
        input.disabled = false;
        sendBtn.disabled = false;
        input.focus();
    }
}

sendBtn.addEventListener('click', sendChat);
input.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') sendChat();
});
</script>
<script>
  $(function() {
    $('.product-search-input').on('input', function() {
      const searchTerm = $(this).val().toLowerCase().trim();

      // Find all product cards on the page
      const products = $('.product-card');

      if (searchTerm === '') {
        // If search is empty, show all products
        products.show();
      } else {
        products.each(function() {
          const title = $(this).find('.card-title').text().toLowerCase();
          if (title.indexOf(searchTerm) !== -1) {
            $(this).show();
          } else {
            $(this).hide();
          }
        });
      }
    });
  });
</script>
<script>
  document.getElementById('chatbot-close').addEventListener('click', function() {
    document.getElementById('chatbot-container').style.display = 'none';
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
