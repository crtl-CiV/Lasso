const gadgets = [
    {
      id: 1,
      name: "iPhone 17 Pro",
      image: "images/iphone-17-pro.jpg",
      category: "Smartphone",
      description:
        "The iPhone 17 Pro delivers Apple's most capable camera system yet alongside genuinely impressive thermal management improvements. However, the promise of all-day battery life gets hampered by iOS 26's aesthetic-first design choices that prioritize visual flair over power efficiency. It's a powerhouse held back by software decisions.",
      features: [
        "6.3 inch LTPO Super Retina XDR OLED with 120Hz refresh rate",
        "Apple A19 Pro (3 nm): Hexa-core (2x4.26 GHz + 4xX.X GHz)",
        "48 MP with 4K 120fps, and 1080p 240fps video camera",
        "3998mAh Battery, Wired, PD3.2, AVS, 50% in 20 min, and 25W wireless charging",
        "5G connectivity and Wi-Fi 7 support",
      ],
      pros: [
        "Outstanding triple 48MP camera system with professional video features",
        "Vapor chamber cooling eliminates overheating during intensive tasks",
        "Fast 40W charging reaches 50% in 20 minutes",
        "Bright 3000-nit display with improved anti-reflective coating",
        "A19 Pro delivers exceptional performance and class-leading Apple restore",
      ],
      cons: [
        "iOS 26's battery optimization issues undermine hardware improvements",
        "Aluminum design is susceptible to scratches; device is heavier and thicker",
        "Premium price and limited cutting-edge AI features question value",
      ],
      rating: 4.3,
    },
    {
      id: 2,
      name: "Gigabyte Aorus Master 16",
      image: "images/Laptop.png",
      category: "Laptop",
      description:
        "The AORUS Master 16 does not try to blend in but stands out with the whole gaming vibe. Whether it be sharp edges, bold LED lights, or a matte finish, the laptop brings out its gaming aesthetics quite boldly, but not in a tacky way.",
      features: [
        "16-inch OLED display WQXGA (1600x2560 pixels) 240Hz",
        "Chipset - Intel Core Ultra 9 275HX Processor",
        "RAM - 32GB DDR5 5600MHz",
        "ROM - 1TB PCIe 4.0 NVMe M.2 SSD",
        "GPU - NVIDIA GeForce RTX 5080 (12GB GDDR7)",
      ],
      pros: [
        "Gaming-centric Design",
        "Bright and vibrant OLED display",
        "Powerful performance",
        "240Hz screen refresh rate",
        "GeForce RTX 5080 can handle most heavy AAA games",
        "Comfortable keyboard and trackpad",
      ],
      cons: [
        "Bulky Design",
        "Runs loud in high-performance mode",
        "GiMate feels a bit gimmicky",
      ],
      rating: 4.0,
    },
    {
      id: 3,
      name: "OnePlus Watch 3",
      image: "images/Watch.jpg",
      category: "Smartwatch",
      description:
        "New for 2025, the OnePlus Watch 3 is an absolutely fantastic new Wear OS smartwatch. It builds on the very successful formula of our previous pick, the OnePlus Watch 2, with its bold, chunky design, impressive AMOLED display, and leading battery life.",
      features: [
        "466 x 466px, AMOLED Display",
        "Snapdragon W5/BES2800",
        "Bluetooth 5.2 and BLE",
        "5-day battery life",
        "32GB Onboard storage",
      ],
      pros: [
        "Best Wear OS battery life on the market",
        "All Google's third-party apps",
        "Classic look",
        "New health features",
      ],
      cons: [
        "Big and heavy",
        "No LTE (yet)",
        "Slight issues with swim tracking & sleep data interpretation",
      ],
      rating: 4.0,
    },
    {
      id: 4,
      name: "Bowers & Wilkins Px8 S2",
      image: "images/Headphones.jpg",
      category: "Headphones",
      description:
        "The Bowers & Wilkins Px8 S2 are about as premium as mass-produced wireless headphones get. The good news is that the sound absolutely lives up to the price tag too. They're a subtle evolution of the Px8 that came before them and the more affordable Px7 S3",
      features: [
        "Battery life of 30 hours (ANC on)",
        "Drivers 2 x 40mm dynamic full-range carbon cone",
        "Frequency response of 10Hz - 22kHz",
        "Premium memory foam ear cushions",
      ],
      pros: [
        "Open, detailed and dynamic sound",
        "High standard of build and finish",
        "Excellent control options",
      ],
      cons: [
        "Can be bettered for ANC",
        "Leather won't please vegans",
        "Expensive",
      ],
      rating: 3.9,
    },
    {
      id: 5,
      name: "Lenovo Legion Tab Gen 3",
      image: "images/Tablet.jpg",
      category: "Tablet",
      description:
        "Lenovo Legion Tab Gen 3 is a compact tablet designed for gamers who want top-tier performance in an easy-to-carry device. It packs a powerful processor into an appealing 8.8-inch design with good battery life, fast radios, solid audio, and even good cameras.",
      features: [
        "8.8 inches and 2,560 by 1,600 pixels",
        "Qualcomm Snapdragon 8 Gen 3",
        "256GB storage with 12GB RAM",
        "6550 mAh and 45W wired charging",
      ],
      pros: [
        "Fast performance",
        "Long-lasting battery",
        "Useful software",
      ],
      cons: [
        "Screen could be brighter",
        "No expansion slot",
      ],
      rating: 4.0,
    },
    {
      id: 6,
      name: "Ricoh GR IIIx",
      image: "images/Camera.jpg",
      category: "Camera",
      description:
        "The Ricoh GRIIIx is the latest model and features a 40mm f2.8 lens versus the standard GR III's wider 28mm f2.8 option, which may make it a more versatile option depending on your proclivities. Personally, we'd prefer the X's 40mm for portraiture while the GR III's 28MM is ideally suited to landscape.",
      features: [
        "4fps Continuous shooting speed",
        "40mm f/2.8-16 Lens",
        "3.0-inch TFT LCD touchscreen monitor",
      ],
      pros: [
        "Large sensor pocket power",
        "Intuitive handling",
        "Quick start up",
        "Sharp raw DNG stills",
      ],
      cons: [
        "No tilt-screen",
        "Poor battery life",
        "Jittery autofocus",
      ],
      rating: 4.2,
    },
    {
        id: 7,
        name: "TCL QM5K ",
        image: "images/SmartTV.png",
        category: "Smart TV",
        description:
          "RGB Mini LED is making waves in the TV industry, with every major brand investing significant resources into developing it. It's still unclear how well they actually perform, though, and it seems that the technology might have a few bugs to work out before it truly surpasses existing Mini LED technology in every way. Overall, it appears that this might be the next evolution in local dimming, which could raise the bar slightly, but it's not quite the OLED-killer that some brands are making it out to be.",
        features: [
          "Google TV", 
          "Quantum Dot Color", 
          "Full Array Local Dimming (FALD) with Mini-LEDs for great contrast", 
          "AIPQ processor for scene optimization", 
          "Dolby Vision", 
          "VRR (up to 144Hz at 1080p/1440p)", 
          "Onkyo 2.1 sound system with Dolby Atmos",
        ],
        pros: [
          "Excellent Picture Quality for Price",
          "Impressive Brightness",
          "Good Gaming Features",
          "Solid Audio",
        ],
        cons: [
          "Limited Local Dimming",
          "Basic Gaming Specs",
          "Narrow Viewing Angle",
        ],
        rating: 4.5,
      },
      {
        id: 8,
        name: "Aventon Level 3",
        image: "images/E-bike.png",
        category: "Ebike",
        description:
          "Aventon's Level 3 focus largely on comfort, aesthetics, and usability. Some changes are quite visible while others, like the electronic wheel lock, are almost entirely hidden. The third-gen Level receives two notable rider comfort updates compared to the Level 2. One is a suspension seatpost to smooth the ride and add some cush for the tush. The other is an adjustable-rise stem with up to 90 degrees of angle adjustment.",
        features: [
          "Power 500W", 
          "Weight 67.5 lb.", 
          "Top Speed	28 mph",
        ],
        pros: [
          "Adjustable stem",
          "Magura hydraulic disc brakes",
          "Great value",
        ],
        cons: [
          "Charging port can be tough to access",
        ],
        rating: 4.5,
      },
      {
        id: 9,
        name: "Roborock Saros 10R",
        image: "images/Robot_Vacuum.png",
        category: "Robot Vacuum",
        description:
          "The Roborock Saros 10R is a very good choice for a household with multiple floor surfaces. Its hard floor pickup performance is outstanding, although it has problems with fine material along edges and in corners on carpet and even more trouble with pet hair, where multiple passes are needed. But it's very good at handling furniture and obstacles, with an impressive obstacle avoidance system. Its low profile means it can travel under very low furniture. It has a full-featured multifunction docking station that does most of the cleaning work for you, and a great mopping system as well.",
        features: [
          "Ultra-slim Design", 
          "Powerful Suction", 
          "Advanced navigation with StarSight Autonomous System 2.0",
        ],
        pros: [
          "Impressive obstacle avoidance system.",
          "Great mopping performance.",
          "Can fit under very low furniture.",
          "Outstanding hard floor pickup.",
        ],
        cons: [
          "Inadequate pet hair pickup.",
          "Poor fine debris pickup on edges and in corners on carpet.",
        ],
        rating: 4.2,
      },
  ];
  
  
  function createStarIcon(filled) {
    const star = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    star.setAttribute("class", filled ? "star filled" : "star");
    star.setAttribute("viewBox", "0 0 24 24");
    star.setAttribute("fill", "currentColor");
    star.setAttribute("aria-hidden", "true");
    
    const path = document.createElementNS("http://www.w3.org/2000/svg", "path");
    path.setAttribute("d", "M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z");
    
    star.appendChild(path);
    return star;
  }
  
  function createGadgetCard(gadget, index) {
    const wrapper = document.createElement("div");
    wrapper.className = "gadget-card-wrapper";
    wrapper.style.animationDelay = `${index * 100}ms`;
    wrapper.setAttribute("data-category", gadget.category);
  
    const card = document.createElement("div");
    card.className = "gadget-card";
    card.setAttribute("tabindex", "0");
    card.setAttribute("role", "button");
    card.setAttribute("aria-label", `Flip card to reveal review for ${gadget.name}`);
    card.setAttribute("aria-pressed", "false");
  
    const cardFront = document.createElement("div");
    cardFront.className = "card-face card-front";
  
    const image = document.createElement("img");
    image.src = gadget.image;
    image.alt = `${gadget.name} - ${gadget.category}`;
    image.className = "card-image";
    image.loading = "lazy";
  
    const overlay = document.createElement("div");
    overlay.className = "card-overlay";
  
    const content = document.createElement("div");
    content.className = "card-content";
  
    const category = document.createElement("span");
    category.className = "card-category";
    category.textContent = gadget.category;
  
    const name = document.createElement("h3");
    name.className = "card-name";
    name.textContent = gadget.name;
  
    const hint = document.createElement("p");
    hint.className = "card-hint";
    hint.textContent = "Click to reveal review";
  
    content.appendChild(category);
    content.appendChild(name);
    content.appendChild(hint);
  
    cardFront.appendChild(image);
    cardFront.appendChild(overlay);
    cardFront.appendChild(content);
  
    const cardBack = document.createElement("div");
    cardBack.className = "card-face card-back";
  
    const backContent = document.createElement("div");
    backContent.className = "card-back-content";
  
    const backInner = document.createElement("div");
    backInner.className = "card-back-inner";
  
    const header = document.createElement("div");
    header.className = "card-header";
  
    const backName = document.createElement("h3");
    backName.className = "card-back-name";
    backName.textContent = gadget.name;
  
    const rating = document.createElement("div");
    rating.className = "rating";
  
    for (let i = 0; i < 5; i++) {
      rating.appendChild(createStarIcon(i < gadget.rating));
    }
  
    const ratingText = document.createElement("span");
    ratingText.className = "rating-text";
    ratingText.textContent = `${gadget.rating}/5`;
    rating.appendChild(ratingText);
  
    header.appendChild(backName);
    header.appendChild(rating);
  
    const descSection = document.createElement("div");
    descSection.className = "review-section";
  
    const descTitle = document.createElement("h4");
    descTitle.className = "section-title";
    descTitle.textContent = "Overview";
  
    const descText = document.createElement("p");
    descText.className = "section-text";
    descText.textContent = gadget.description;
  
    descSection.appendChild(descTitle);
    descSection.appendChild(descText);
  
    const featuresSection = document.createElement("div");
    featuresSection.className = "review-section";
  
    const featuresTitle = document.createElement("h4");
    featuresTitle.className = "section-title";
    featuresTitle.textContent = "Key Features";
  
    const featuresList = document.createElement("ul");
    featuresList.className = "features-list";
  
    gadget.features.forEach((feature) => {
      const li = document.createElement("li");
      li.textContent = feature;
      featuresList.appendChild(li);
    });
  
    featuresSection.appendChild(featuresTitle);
    featuresSection.appendChild(featuresList);
  
    const prosCons = document.createElement("div");
    prosCons.className = "pros-cons";
  
    const prosSection = document.createElement("div");
    prosSection.className = "pros-cons-section";
  
    const prosTitle = document.createElement("h4");
    prosTitle.className = "pros-title";
    prosTitle.textContent = "Pros";
  
    const prosList = document.createElement("ul");
    prosList.className = "pros-list";
  
    gadget.pros.forEach((pro) => {
      const li = document.createElement("li");
      li.textContent = pro;
      prosList.appendChild(li);
    });
  
    prosSection.appendChild(prosTitle);
    prosSection.appendChild(prosList);
  
    const consSection = document.createElement("div");
    consSection.className = "pros-cons-section";
  
    const consTitle = document.createElement("h4");
    consTitle.className = "cons-title";
    consTitle.textContent = "Cons";
  
    const consList = document.createElement("ul");
    consList.className = "cons-list";
  
    gadget.cons.forEach((con) => {
      const li = document.createElement("li");
      li.textContent = con;
      consList.appendChild(li);
    });
  
    consSection.appendChild(consTitle);
    consSection.appendChild(consList);
  
    prosCons.appendChild(prosSection);
    prosCons.appendChild(consSection);
  
    const flipHint = document.createElement("p");
    flipHint.className = "flip-hint";
    flipHint.textContent = "Click to flip back";
  
    backInner.appendChild(header);
    backInner.appendChild(descSection);
    backInner.appendChild(featuresSection);
    backInner.appendChild(prosCons);
    backInner.appendChild(flipHint);
  
    backContent.appendChild(backInner);
    cardBack.appendChild(backContent);
  
    card.appendChild(cardFront);
    card.appendChild(cardBack);
    wrapper.appendChild(card);
  
    let isFlipped = false;
  
    const flipCard = () => {
      isFlipped = !isFlipped;
      card.classList.toggle("flipped", isFlipped);
      card.setAttribute("aria-pressed", isFlipped.toString());
    };
  
    card.addEventListener("click", flipCard);
  
    card.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        flipCard();
      }
    });
  
    return wrapper;
  }
  
  
  function renderGadgets(containerId, limit = null) {
    const container = document.getElementById(containerId);
    
    if (!container) return;
    
    container.innerHTML = '';
    
    let gadgetsToRender = [...gadgets];
    
    if (limit) {
      gadgetsToRender = gadgetsToRender
        .sort((a, b) => b.rating - a.rating)
        .slice(0, limit);
    }
    
    gadgetsToRender.forEach((gadget, index) => {
      const card = createGadgetCard(gadget, index);
      container.appendChild(card);
    });
  }
  
  
  function filterGadgetsByCategory(category) {
    const cards = document.querySelectorAll('.gadget-card-wrapper');
    
    cards.forEach(cardWrapper => {
      const cardCategory = cardWrapper.getAttribute('data-category');
      
      if (category === 'all' || cardCategory === category) {
        cardWrapper.style.display = '';
      } else {
        cardWrapper.style.display = 'none';
      }
    });
  }
  
  
  function initSearch() {
    const searchInput = document.getElementById('searchInput');
    
    if (!searchInput) return;
    
    searchInput.addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const cards = document.querySelectorAll('.gadget-card-wrapper');
      
      cards.forEach(cardWrapper => {
        const card = cardWrapper.querySelector('.gadget-card');
        const name = card.querySelector('.card-name');
        const category = card.querySelector('.card-category');
        
        if (name && category) {
          const nameText = name.textContent.toLowerCase();
          const categoryText = category.textContent.toLowerCase();
          
          if (nameText.includes(searchTerm) || categoryText.includes(searchTerm)) {
            cardWrapper.style.display = '';
          } else {
            cardWrapper.style.display = 'none';
          }
        }
      });
    });
  }
  
  
  function initMenuToggle() {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (!menuToggle || !navMenu) return;
    
    menuToggle.addEventListener('click', function(event) {
      event.stopPropagation();
      menuToggle.classList.toggle('active');
      navMenu.classList.toggle('active');
    });
    
    const navLinks = navMenu.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
      link.addEventListener('click', function() {
        menuToggle.classList.remove('active');
        navMenu.classList.remove('active');
      });
    });
    
    document.addEventListener('click', function(event) {
      if (!menuToggle.contains(event.target) && !navMenu.contains(event.target)) {
        menuToggle.classList.remove('active');
        navMenu.classList.remove('active');
      }
    });
    
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        menuToggle.classList.remove('active');
        navMenu.classList.remove('active');
      }
    });
  }
  
  
  function initDropdown() {
    const dropdown = document.querySelector('.nav-dropdown');
    
    if (!dropdown) return;
    
    const dropdownMenu = dropdown.querySelector('.dropdown-menu');
    
    dropdown.addEventListener('mouseenter', function() {
      dropdownMenu.classList.add('show');
    });
    
    dropdown.addEventListener('mouseleave', function() {
      dropdownMenu.classList.remove('show');
    });
  }
  
  
  function init() {
    renderGadgets('featuredGrid', 3);
    
    renderGadgets('gadgetsGrid');
    
    const gadgetCountElement = document.getElementById('gadgetCount');
    if (gadgetCountElement) {
      gadgetCountElement.textContent = gadgets.length;
    }
    
    initMenuToggle();
    initSearch();
    initDropdown();
  }
  
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }