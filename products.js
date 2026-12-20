// ====== НАСТРОЙКИ МАГАЗИНА ======
// WhatsApp нөміріңіз: елді кодымен, "+" және бос орынсыз (мысалы 77011234567)
const WA_NUMBER = "77000000000";

// ====== ТОВАРЛАР ======
// Жаңа телефон қосу үшін блокты көшіріп, өзгертіңіз.
// category: "iPhone" | "Samsung" | "Xiaomi" | "Басқа" (кез келген атау — чип автоматты шығады)
// price: сан (мысалы 179000) немесе null → "Бағасын сұраңыз"
// images: суреттер жолы. Бос қалдырсаңыз — уақытша сурет көрсетіледі.
//   Суреттерді images/ папкасына салыңыз: ["images/13pro-1.jpg", "images/13pro-2.jpg"]
// specs: қысқа жолдар (батарея, жағдайы, жиынтығы)
// note: жасыл түсті ескерту (сыйлық және т.б.)
const PRODUCTS = [
  {
    id: "iphone-13-pro-128",
    category: "iPhone",
    name: "iPhone 13 Pro",
    subtitle: "128 ГБ, алтын түсті",
    specs: ["Батарея 75%", "Жөнделмеген", "Қорабымен"],
    note: "Сыйлыққа: шыны, қап, iCloud",
    price: null,
    images: [
      "images/13pro-1.jpg",
      "images/13pro-2.jpg",
      "images/13pro-3.jpg",
      "images/13pro-4.jpg",
    ],
  },
  {
    id: "iphone-13-256",
    category: "iPhone",
    name: "iPhone 13",
    subtitle: "256 ГБ, жасыл",
    specs: ["Батарея 91%", "Жөнделмеген"],
    note: "Сыйлыққа: шыны, қап, iCloud",
    price: 179000,
    images: [
      "images/13-1.jpg",
      "images/13-2.jpg",
      "images/13-3.jpg",
      "images/13-4.jpg",
    ],
  },
];
