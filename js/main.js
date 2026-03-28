// PRODUCTS DATA
const products = [
  { id: 1, name: "Dress & Pants Set", price: 200, img: "images/product1.jpg" },
  { id: 2, name: "3 Pieces Outfit", price: 500, img: "images/product2.jpg" },
  { id: 3, name: "Jumpsuit", price: 300, img: "images/product3.jpg" },
  { id: 4, name: "2 Pieces Outfit", price: 800, img: "images/product4.jpg" },
  { id: 5, name: "2 Pieces Dress", price: 400, img: "images/product5.jpg" },
  { id: 6, name: "Dress", price: 600, img: "images/product6.jpg" },
  { id: 7, name: "2 Pieces Dress", price: 700, img: "images/product7.jpg" },
  { id: 8, name: "2 Pieces Dress", price: 900, img: "images/product8.jpg" },
  { id: 9, name: "2 Pieces Dress", price: 1000, img: "images/product9.jpg" },
  { id: 10, name: "2 Pieces Dress", price: 1100, img: "images/product10.jpg" },
  { id: 11, name: "2 Pieces Dress", price: 1200, img: "images/product11.jpg" },
  { id: 12, name: "2 Pieces Dress", price: 1300, img: "images/product12.jpg" },
  { id: 13, name: "2 Pieces Outfit", price: 1400, img: "images/product13.jpg" },
  { id: 14, name: "2 Pieces Outfit", price: 1500, img: "images/product14.jpg" },
  { id: 15, name: "2 Pieces Outfit", price: 1600, img: "images/product15.jpg" }
];

// ELEMENTS
const container = document.getElementById("products-list");
const searchInput = document.getElementById("search");
const empty = document.getElementById("empty");

// CART
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// DISPLAY PRODUCTS
function displayProducts(list) {

  if (!container) return;

  container.innerHTML = "";

  if (list.length === 0) {
    empty.style.display = "block";
    return;
  }

  empty.style.display = "none";

  list.forEach(p => {

    container.innerHTML += `
      <div class="col-md-4 col-lg-3 mb-4">

        <!-- CARD -->
        <div class="card shadow-sm h-100">

          <!-- 🔥 CLICKABLE IMAGE -->
          <a href="details.html?id=${p.id}">
            <img src="${p.img}" class="card-img-top">
          </a>

          <div class="card-body text-center">

            <h5>${p.name}</h5>
            <p class="text-success fw-bold">${p.price} EGP</p>

            <button class="btn btn-dark w-100 mb-2"
              onclick="addToCart(${p.id})">
              Add to Cart 🛒
            </button>

            <button class="btn btn-danger w-100"
              onclick="removeFromCart(${p.id})">
              Remove ❌
            </button>

          </div>

        </div>

      </div>
    `;
  });
}

// FIRST LOAD
displayProducts(products);

// SEARCH
if (searchInput) {
  searchInput.addEventListener("keyup", function () {
    let value = this.value.toLowerCase();

    let filtered = products.filter(p =>
      p.name.toLowerCase().includes(value)
    );

    displayProducts(filtered);
  });
}

// ADD TO CART
function addToCart(id) {

  const product = products.find(p => p.id === id);

  const existing = cart.find(item => item.id === id);

  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ ...product, qty: 1 });
  }

  localStorage.setItem("cart", JSON.stringify(cart));

  alert(product.name + " added ✅");
}

// REMOVE FROM CART (من صفحة المنتجات)
function removeFromCart(id) {

  cart = cart.filter(item => item.id !== id);

  localStorage.setItem("cart", JSON.stringify(cart));

  alert("Removed ❌");
}

// CART PAGE
const cartContainer = document.getElementById("cart-items");
const totalElement = document.getElementById("total");

if (cartContainer && totalElement) {

  let total = 0;

  cartContainer.innerHTML = "";

  cart.forEach((item, index) => {

    cartContainer.innerHTML += `
      <div class="card mb-2 p-3 d-flex justify-content-between align-items-center">

        <div>
          <b>${item.name}</b><br>
          <small>${item.price} EGP × ${item.qty}</small>
        </div>

        <div>
          <button class="btn btn-danger btn-sm"
            onclick="removeItem(${index})">
            ❌
          </button>
        </div>

      </div>
    `;

    total += item.price * item.qty;
  });

  totalElement.innerText = "Total: " + total + " EGP 💰";
}

// REMOVE ITEM من cart page
function removeItem(index) {
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  location.reload();
}