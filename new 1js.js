// Initial slide index
var slideIndex = 1;

function plusSlides(n) {
    showSlides(slideIndex += n);
}

function currentSlide(n) {
    showSlides(slideIndex = n);
}

function showSlides(n) {
    var i;
    var slides = document.getElementsByClassName("custom-slider");
    var dots = document.getElementsByClassName("dot");
    if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    for (i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }
    for (i = 0; i < dots.length; i++) {
        dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex-1].style.display = "block";
    dots[slideIndex-1].className += " active";
}





/* Sidenav wiring: wait until DOM is ready so elements exist */
function openNav() {
  var sidenav = document.getElementById("mySidenav");
  if (sidenav) sidenav.classList.add("active");
}

function closeNav() {
  var sidenav = document.getElementById("mySidenav");
  if (sidenav) sidenav.classList.remove("active");
}

document.addEventListener('DOMContentLoaded', function() {
  var openBtn = document.getElementById("openBtn");
  var closeBtn = document.getElementById("closeBtn");

  if (openBtn) {
    openBtn.addEventListener('click', function(e) {
      e.preventDefault();
      openNav();
    });
  }

  if (closeBtn) {
    closeBtn.addEventListener('click', function(e) {
      e.preventDefault();
      closeNav();
    });
  }

  // Close sidenav when clicking outside of it
  document.addEventListener('click', function(e) {
    var sidenav = document.getElementById("mySidenav");
    if (!sidenav) return;
    var target = e.target;
    if (sidenav.classList.contains('active')) {
      // if clicked outside sidenav and not on openBtn, close
      if (!sidenav.contains(target) && (!openBtn || !openBtn.contains(target))) {
        closeNav();
      }
    }
  });

  // Close on ESC
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeNav();
  });
});










// -----------------------
// MENU HAMBURGERS
// ----------------------- 
document.addEventListener('DOMContentLoaded', function() {
  var sidenav = document.getElementById("mySidenav");
  var openBtn = document.getElementById("openBtn");
  var closeBtn = document.getElementById("closeBtn");
  var overlay = document.getElementById("sidenavOverlay") || document.createElement('div');

  // ensure overlay exists in DOM
  if (!document.getElementById("sidenavOverlay")) {
    overlay.id = "sidenavOverlay";
    overlay.className = "sidenav-overlay";
    document.body.appendChild(overlay);
  }

  // position sidenav off-canvas by its own width
  function positionClosed() {
    if (!sidenav) return;
    var w = sidenav.offsetWidth || 320;
    sidenav.style.left = '-' + w + 'px';
  }
  positionClosed();

  // keep closed position on resize when not open
  window.addEventListener('resize', function() {
    if (!sidenav) return;
    if (!sidenav.classList.contains('open')) positionClosed();
  });

  function openNav() {
    if (!sidenav) return;
    sidenav.classList.add("open");
    sidenav.style.left = '0';
    overlay.classList.add('visible');
    document.body.style.overflow = 'hidden';
  }
  function closeNav() {
    if (!sidenav) return;
    var w = sidenav.offsetWidth || 320;
    sidenav.classList.remove("open");
    sidenav.style.left = '-' + w + 'px';
    overlay.classList.remove('visible');
    document.body.style.overflow = '';
  }

  if (openBtn) {
    openBtn.addEventListener('click', function(e) {
      e.preventDefault();
      openNav();
    });
  }
  if (closeBtn) {
    closeBtn.addEventListener('click', function(e) {
      e.preventDefault();
      closeNav();
    });
  }

  // click outside to close
  document.addEventListener('click', function(e) {
    if (!sidenav) return;
    if (!sidenav.classList.contains('open')) return;
    var target = e.target;
    if (sidenav.contains(target) || (openBtn && openBtn.contains(target))) return;
    closeNav();
  });

  // ESC closes
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeNav();
  });

  // ensure initial closed left is applied after fonts/images load
  window.addEventListener('load', positionClosed);
});





















const allLinks = document.querySelectorAll(".tabs a");
const allTabs = document.querySelectorAll(".tab-content");

allLinks.forEach((elem) => {
  elem.addEventListener('click', function() {
    const linkId = elem.id;
    const hrefLinkClick = elem.href;

    allLinks.forEach((link) => {
      if (link.href == hrefLinkClick){
        link.classList.add("active");
      } else {
        link.classList.remove('active');
      }
    });

    allTabs.forEach((tab) => {
      if (tab.id.includes(linkId)) {
        tab.classList.add("tab-content--active");
        // generate content for tab
        generateTabItems(
          elem,
          tab
        );    
      } else {
        tab.classList.remove('tab-content--active');
      }
    });
  });
});

//? mocked for example
const tabRecords = [
  {
    src: 'assets/profile.jpg',
    name: 'James Alexander',
    description: 'Joined 10 minutes ago',
    type: 'user',
    status: 'active'
  },
  {
    src: 'assets/profile-woman.jpg',
    name: 'Lilia Taylor',
    description: 'Joined 30 minutes ago',
    type: 'user',
    status: 'inactive'
  },
  {
    src: 'assets/image.svg',
    name: 'Profile photo',
    description: 'Uploaded 20 minutes ago',
    type: 'file'
  },
  {
    src: 'assets/folder.svg',
    name: 'CV Folder',
    description: 'Created 2 days ago',
    type: 'file'
  },
];

//? predefined filter functions
const filter = {
  ['all']: () => true,
  ['user']: (record) => record.type === 'user',
  ['file']: (record) => record.type === 'file',
}

const generateTabItems = (elem, tabContent) => {
  const filterName = elem.name;

  const filterFunction = filter[filterName];

  const mappedRecords = tabRecords
    .filter(filterFunction)
    .map(
      (record) => {
      return DOMPurify.sanitize(`<div class="record">
        <div class="avatar__wrapper">
          <img
             src="${record.src}"
             class="avatar avatar--${record.type}"
             alt="Profile"
          >
          ${record.type==='user' && record.status ?
            `<div class="status">
                <div class="
                    status__inner 
                    status__inner--${record.status}">
                </div>
            </div>`
            : ''
          }
        </div>
        <div class="content">
          <div class="title">
            ${record.name}
          </div>
          <div class="description">
            ${record.description}
          </div> 
        </div>
      </div>`);
  });

  tabContent.innerHTML = mappedRecords.join('');
}

//? handle proper selection for initial load
const currentHash = window.location.hash;

let activeLink = document.querySelector(`.tabs a`);

if (currentHash) {
  const visibleHash = document.getElementById(
    `${currentHash}`
  );

  if (visibleHash) {
    activeLink = visibleHash;
  }
}

const activeTab = document.querySelector(
  `#${activeLink.id}-content`
);

activeLink.classList.toggle('active');
activeTab.classList.toggle('tab-content--active');

generateTabItems(activeLink, activeTab);

// -----------------------
// Product catalog data + filtering
// -----------------------
const products = [
  // BURGERS
  { id: 'p0', name: 'Le HEFTY Giga', category: 'burger', price: 12, img: 'mega_burger_premium_1775831218371.png', popular: 100, released: '2026-04-10', rating: 5.0 },
  { id: 'p1', name: 'Double Whopper', category: 'burger', price: 19, img: 'image/kisspng-whopper-hamburger-cheeseburger-french-fries-big-ki-burger-king-5ab6e58ebe4b38.2222352015219357587795-removebg-preview.png', popular: 95, released: '2024-05-01', rating: 4.7 },
  { id: 'p2', name: 'MAXI Legumes', category: 'burger', price: 20, img: 'image/burger/transparent_2024-05-16T21-32-43.png', popular: 76, released: '2024-04-20', rating: 4.3 },
  { id: 'p4', name: 'TRIPLE Steak', category: 'burger', price: 28, img: 'https://www.sospizza-mamirolle.fr/wp-content/uploads/2021/04/triplecheeseburger.png', popular: 65, released: '2023-12-01', rating: 4.2 },
  { id: 'p7', name: 'Double Simple', category: 'burger', price: 15, img: 'image/burger/transparent_2024-05-16T21-35-21.png', popular: 60, released: '2024-02-22', rating: 4.0 },
  { id: 'p8', name: 'MAXI Bacon', category: 'burger', price: 26, img: 'image/burger/transparent_2024-05-16T21-36-20.png', popular: 90, released: '2024-07-01', rating: 4.8 },
  { id: 'p9', name: 'HEFTY Cheese BBQ', category: 'burger', price: 14, img: 'image/BURGER DOUBLE CHEESE.png', popular: 92, released: '2024-08-10', rating: 4.9 },
  { id: 'p10', name: 'Bacon Deluxe', category: 'burger', price: 16, img: 'image/BURGERDOUBLE CHEESE.png', popular: 85, released: '2024-09-01', rating: 4.6 },
  
  // POULET
  { id: 'p3', name: 'Simple Poulet', category: 'poulet', price: 15, img: 'https://static.vecteezy.com/system/resources/previews/034/763/822/non_2x/ai-generated-fried-chicken-burger-free-png.png', popular: 82, released: '2024-06-10', rating: 4.5 },
  { id: 'p12', name: 'Nuggets x6', category: 'poulet', price: 6, img: 'https://static.vecteezy.com/system/resources/previews/027/537/104/non_2x/crispy-golden-chicken-nuggets-isolated-on-transparent-background-png.png', popular: 98, released: '2024-01-20', rating: 4.8 },
  { id: 'p13', name: 'Wings x5', category: 'poulet', price: 9, img: 'https://static.vecteezy.com/system/resources/previews/025/067/623/non_2x/fried-chicken-wings-with-spicy-dip-isolated-on-transparent-background-generative-ai-png.png', popular: 88, released: '2024-02-15', rating: 4.4 },
  
  // KEBAB
  { id: 'p6', name: 'Burger Kebab', category: 'kebab', price: 23, img: 'image/burger/transparent_2024-05-16T21-34-09.png', popular: 88, released: '2024-03-18', rating: 4.6 },
  { id: 'p14', name: 'Galette Hefty', category: 'kebab', price: 12, img: 'https://png.pngtree.com/png-vector/20231017/ourmid/pngtree-doner-kebab-shawarma-on-transparent-background-png-image_10206159.png', popular: 78, released: '2024-04-10', rating: 4.1 },
  
  // PETIT-DÉJ
  { id: 'p5', name: 'Oeuf Minute', category: 'oeuf', price: 19, img: 'image/burger/transparent_2024-05-16T21-34-01.png', popular: 70, released: '2024-01-15', rating: 4.4 },
  { id: 'p15', name: 'Bacon Egg Muffin', category: 'oeuf', price: 8, img: 'https://png.pngtree.com/png-vector/20231019/ourmid/pngtree-breakfast-muffin-sandwich-with-egg-and-bacon-isolated-transparent-background-png-image_10257321.png', popular: 82, released: '2024-02-01', rating: 4.5 },
  
  // ACCOMPAGNEMENTS
  { id: 'p16', name: 'Frites Maison M', category: 'accompagne', price: 4, img: 'https://png.pngtree.com/png-vector/20231020/ourmid/pngtree-french-fries-in-box-with-ketchup-isolated-transparent-background-png-image_10292700.png', popular: 99, released: '2023-10-01', rating: 4.9 },
  { id: 'p17', name: 'Frites Maison L', category: 'accompagne', price: 5, img: 'https://png.pngtree.com/png-vector/20231020/ourmid/pngtree-french-fries-in-box-with-ketchup-isolated-transparent-background-png-image_10292700.png', popular: 95, released: '2023-10-01', rating: 4.8 },
  { id: 'p18', name: 'Onion Rings x8', category: 'accompagne', price: 6, img: 'https://static.vecteezy.com/system/resources/previews/025/268/739/non_2x/golden-crispy-onion-rings-isolated-on-transparent-background-generative-ai-png.png', popular: 80, released: '2024-05-10', rating: 4.4 },
  { id: 'p19', name: 'Mozzarella Sticks x4', category: 'accompagne', price: 7, img: 'https://static.vecteezy.com/system/resources/previews/025/067/647/non_2x/deep-fried-crispy-mozzarella-cheese-sticks-isolated-on-transparent-background-generative-ai-png.png', popular: 84, released: '2024-06-01', rating: 4.6 },
  
  // BOISSONS
  { id: 'p20', name: 'Coca-Cola 33cl', category: 'boisson', price: 3, img: 'https://static.vecteezy.com/system/resources/previews/024/513/116/non_2x/coke-soda-can-isolated-on-transparent-background-generative-ai-png.png', popular: 100, released: '2023-01-01', rating: 5.0 },
  { id: 'p21', name: 'Orange Juice', category: 'boisson', price: 4, img: 'https://static.vecteezy.com/system/resources/previews/027/293/566/non_2x/orange-juice-glass-isolated-on-transparent-background-png.png', popular: 70, released: '2023-05-15', rating: 4.2 },
  { id: 'p22', name: 'Milkshake Vanille', category: 'boisson', price: 7, img: 'https://static.vecteezy.com/system/resources/previews/025/268/382/non_2x/delicious-vanilla-milkshake-isolated-on-transparent-background-generative-ai-png.png', popular: 92, released: '2024-07-01', rating: 4.9 },
  { id: 'p23', name: 'Milkshake Chocolat', category: 'boisson', price: 7, img: 'https://static.vecteezy.com/system/resources/previews/025/067/833/non_2x/delicious-chocolate-milkshake-isolated-on-transparent-background-generative-ai-png.png', popular: 90, released: '2024-07-01', rating: 4.8 },
  
  // DESSERTS
  { id: 'p24', name: 'Cookie HEFTY', category: 'dessert', price: 4, img: 'https://static.vecteezy.com/system/resources/previews/027/144/852/non_2x/chocolate-chip-cookie-isolated-on-transparent-background-png.png', popular: 88, released: '2024-10-01', rating: 4.7 },
  { id: 'p25', name: 'Muffin Choco', category: 'dessert', price: 5, img: 'https://static.vecteezy.com/system/resources/previews/027/537/115/non_2x/delicious-chocolate-muffin-isolated-on-transparent-background-png.png', popular: 80, released: '2024-03-01', rating: 4.3 },
  { id: 'p26', name: 'Sundae Caramel', category: 'dessert', price: 6, img: 'https://static.vecteezy.com/system/resources/previews/025/268/564/non_2x/delicious-caramel-ice-cream-sundae-isolated-on-transparent-background-generative-ai-png.png', popular: 94, released: '2024-06-20', rating: 4.8 }
];

// Example of menu-style products: each menu includes components (name + price)
products.push(
  {
    id: 'm1',
    name: 'Menu Double Cheese',
    category: 'menu',
    components: [
      { name: 'Double Cheese Burger', price: 14 },
      { name: 'Large Fries', price: 4 },
      { name: 'Drink', price: 2 }
    ],
    img: 'image/BURGER DOUBLE CHEESE.png',
    popular: 88,
    released: '2024-06-01',
    rating: 4.6
  }
);

products.push(
  {
    id: 'm2',
    name: 'Menu Poulet Maxi',
    category: 'menu',
    components: [
      { name: 'Poulet Maxi', price: 13 },
      { name: 'Fries', price: 3 },
      { name: 'Soda', price: 2 }
    ],
    img: 'image/60cb10f5310041dbb3270cc8e0cf6604.jpg',
    popular: 75,
    released: '2024-07-10',
    rating: 4.4
  }
);

let productListEl, searchInput, genreFilter, sortFilter;

function renderProducts(list) {
  if (!productListEl) return;
  // create cards markup
  const html = list.map(p => `
    <div class="product-card" data-category="${p.category}">
      <div class="product-image-wrapper">
        <img class="product-image" src="${p.img}" alt="${p.name}">
        ${p.popular > 90 ? '<span class="popular-badge">Populaire</span>' : ''}
      </div>
      <div class="product-details">
        <div class="product-header">
          <h3 class="product-title">${p.name}</h3>
          <span class="product-price">$${p.price}</span>
        </div>
        <div class="product-rating">
            <i class="fas fa-star"></i>
            <span>${p.rating}</span>
        </div>
        <div class="product-actions">
          <button class="btn-add-cart" data-id="${p.id}">
            <i class="fas fa-plus"></i> Ajouter
          </button>
          <button class="btn-quick-view"><i class="fas fa-eye"></i></button>
        </div>
      </div>
    </div>
  `).join('');

  productListEl.innerHTML = html || '<div class="no-results">Aucun burger ne correspond à votre recherche.</div>';
}

function applyFilters() {
  const search = (searchInput && searchInput.value || '').trim().toLowerCase();
  const genre = (genreFilter && genreFilter.value) || '';
  const sort = (sortFilter && sortFilter.value) || 'popular';

  let filtered = products.slice();

  // search by name or id
  if (search) {
    filtered = filtered.filter(p => p.name.toLowerCase().includes(search) || p.id.toLowerCase() === search);
  }

  // genre/category filter
  if (genre) {
    filtered = filtered.filter(p => p.category === genre);
  }

  // sort
  if (sort === 'popular') {
    filtered.sort((a,b) => b.popular - a.popular);
  } else if (sort === 'recent') {
    filtered.sort((a,b) => new Date(b.released) - new Date(a.released));
  } else if (sort === 'rating') {
    filtered.sort((a,b) => b.rating - a.rating);
  }

  renderProducts(filtered);
}

// attach events
document.addEventListener('DOMContentLoaded', function() {
  // Initialize elements
  productListEl = document.getElementById('product-list');
  searchInput = document.getElementById('search-input');
  genreFilter = document.getElementById('genre-filter');
  sortFilter = document.getElementById('sort-filter');

  // initial render
  if (productListEl) {
    renderProducts(products);
  }

  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }
  if (genreFilter) {
    genreFilter.addEventListener('change', applyFilters);
  }
  if (sortFilter) {
    sortFilter.addEventListener('change', applyFilters);
  }

  // initialize slider if elements exist
  if (document.getElementsByClassName("custom-slider").length > 0) {
    showSlides(slideIndex);
  }

  // delegate add-to-cart clicks (simple behavior)
  document.body.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-add-cart');
    if (btn) {
      const id = btn.getAttribute('data-id');
      alert('Ajouté au panier : ' + id);
    }
  });
});



