// =====================================================
// ACTIVIDAD 2: SISTEMA DE OBJETOS
// =====================================================

class Producto {
  constructor(id, nombre, categoria, precio, stock) {
    this.id = id;
    this.nombre = nombre;
    this.categoria = categoria;
    this.precio = precio;
    this.stock = stock;
  }

  obtenerPrecioFinal() {
    return this.precio;
  }

  estaDisponible() {
    return this.stock > 0;
  }

  reducirStock() {
    if (this.stock > 0) {
      this.stock--;
      return true;
    }
    return false;
  }
}

class ProductoEnOferta extends Producto {
  constructor(id, nombre, categoria, precio, stock, descuento) {
    super(id, nombre, categoria, precio, stock);
    this.descuento = descuento;
  }

  obtenerPrecioFinal() {
    return Math.round(this.precio * (1 - this.descuento / 100));
  }
}

class Carrito {
  constructor() {
    this.items = [];
  }

  agregar(producto) {
    if (!producto.reducirStock()) return false;
    this.items.push(producto);
    // Evento personalizado: avisa que el carrito cambió
    document.dispatchEvent(new CustomEvent("carritoActualizado", {
      detail: { producto: producto }
    }));
    return true;
  }

  total() {
    return this.items.reduce((suma, p) => suma + p.obtenerPrecioFinal(), 0);
  }
}

const productos = [
  new Producto(1, "Notebook", "tecnologia", 549990, 5),
  new ProductoEnOferta(2, "Audifonos", "tecnologia", 39990, 10, 25),
  new Producto(3, "Jeans", "ropa", 29990, 12),
  new ProductoEnOferta(4, "Poleron", "ropa", 24990, 8, 30),
  new Producto(5, "Mouse", "tecnologia", 19990, 2),
];

const carrito = new Carrito();


// =====================================================
// ACTIVIDAD 1: BÚSQUEDA Y FILTRADO
// =====================================================

// Referencias a los elementos del DOM
const searchInput = document.getElementById("search-input");
const searchButton = document.getElementById("search-button");
const categoryFilter = document.getElementById("category-filter");
const maxPrice = document.getElementById("max-price");
const resultsContainer = document.getElementById("results-container");

// Muestra en la página la lista de productos recibida
function mostrarResultados(lista) {
  resultsContainer.innerHTML = ""; // limpia los resultados anteriores

  if (lista.length === 0) {
    resultsContainer.innerHTML = "<p>No se encontraron productos.</p>";
    return;
  }

  lista.forEach(producto => {
    const tarjeta = document.createElement("div");
    tarjeta.className = "product-card";
    tarjeta.dataset.id = producto.id;
    tarjeta.innerHTML = `
      <h3>${producto.nombre}</h3>
      <p>$${producto.obtenerPrecioFinal()}</p>
      <p>Stock: ${producto.stock}</p>
      <button class="add">Agregar al carrito</button>
    `;
    resultsContainer.appendChild(tarjeta);
  });
}

// Filtra los productos según el texto, la categoría y el precio máximo
function filtrarProductos() {
  const texto = searchInput.value.toLowerCase();
  const categoria = categoryFilter.value;
  const precioMax = parseFloat(maxPrice.value);

  const resultado = productos.filter(p => {
    const okTexto = p.nombre.toLowerCase().includes(texto);
    const okCategoria = categoria === "todas" || p.categoria === categoria;
    const okPrecio = isNaN(precioMax) || p.obtenerPrecioFinal() <= precioMax;
    return okTexto && okCategoria && okPrecio;
  });

  mostrarResultados(resultado);
}

// Eventos que actualizan los resultados dinámicamente
searchButton.addEventListener("click", filtrarProductos);
searchInput.addEventListener("input", filtrarProductos);
categoryFilter.addEventListener("change", filtrarProductos);
maxPrice.addEventListener("input", filtrarProductos);

// Muestra todos los productos al cargar la página
mostrarResultados(productos);


// =====================================================
// ACTIVIDAD 3: EVENTOS, NOTIFICACIONES Y CARRITO
// =====================================================

const notifications = document.getElementById("notifications");
const cartCount = document.getElementById("cart-count");
const cartTotal = document.getElementById("cart-total");
const promoBanner = document.getElementById("promo-banner");

// Muestra una notificación que desaparece a los 3 segundos
function mostrarNotificacion(mensaje, tipo) {
  const div = document.createElement("div");
  div.className = "notification " + tipo;
  div.textContent = mensaje;
  notifications.appendChild(div);
  setTimeout(() => div.remove(), 3000);
}

// Clic en "Agregar al carrito" (delegación de eventos)
resultsContainer.addEventListener("click", e => {
  if (!e.target.classList.contains("add")) return;
  const id = Number(e.target.closest(".product-card").dataset.id);
  const producto = productos.find(p => p.id === id);

  if (!carrito.agregar(producto)) {
    mostrarNotificacion("⚠ " + producto.nombre + " está agotado", "warning");
  }
});

// Escucha el evento personalizado y actualiza el carrito en tiempo real
document.addEventListener("carritoActualizado", e => {
  const producto = e.detail.producto;

  cartCount.textContent = carrito.items.length;
  cartTotal.textContent = carrito.total();

  mostrarNotificacion("✔ " + producto.nombre + " agregado al carrito", "success");

  if (producto instanceof ProductoEnOferta) {
    mostrarNotificacion("🔥 ¡Ahorraste " + producto.descuento + "% en " + producto.nombre + "!", "promo");
  }

  if (producto.stock > 0 && producto.stock <= 2) {
    mostrarNotificacion("⚠ Quedan solo " + producto.stock + " unidades de " + producto.nombre, "warning");
  }

  filtrarProductos(); // refresca el stock en las tarjetas
});

// Promociones que cambian automáticamente cada 8 segundos
const promociones = [
  "🔥 25% de descuento en Audifonos",
  "👕 Polerones con 30% OFF",
  "🚚 Despacho gratis en compras sobre $100.000",
];
let indicePromo = 0;

function mostrarPromocion() {
  promoBanner.textContent = promociones[indicePromo];
  mostrarNotificacion(promociones[indicePromo], "promo");
  indicePromo = (indicePromo + 1) % promociones.length;
}

mostrarPromocion();
setInterval(mostrarPromocion, 8000);