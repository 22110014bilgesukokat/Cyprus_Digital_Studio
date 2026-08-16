const currentPath = window.location.pathname;

let messages = {
  successTitle: "Mesajınız başarıyla gönderildi!",
  successText: "En kısa sürede sizinle iletişime geçeceğiz.",
};

if (currentPath.includes("/en/")) {
  messages = {
    successTitle: "Your message has been sent successfully!",
    successText: "We will contact you as soon as possible.",
  };
}

if (currentPath.includes("/ru/")) {
  messages = {
    successTitle: "Ваше сообщение успешно отправлено!",
    successText: "Мы свяжемся с вами в ближайшее время.",
  };
}

if (currentPath.includes("/ar/")) {
  messages = {
    successTitle: "تم إرسال رسالتك بنجاح!",
    successText: "سنتواصل معك في أقرب وقت ممكن.",
  };
}

/* ========================================
   HEADER LANGUAGE DROPDOWN
======================================== */

const languageButton = document.getElementById("languageButton");
const languageDropdown = document.getElementById("languageDropdown");
const languageSwitcher = document.querySelector(
  ".header-language-switcher",
);

function closeLanguageDropdown() {
  if (!languageButton || !languageDropdown) {
    return;
  }

  languageDropdown.classList.remove("is-open");
  languageButton.setAttribute("aria-expanded", "false");
}

if (languageButton && languageDropdown && languageSwitcher) {
  languageButton.addEventListener("click", function (event) {
    event.stopPropagation();

    const isOpen = languageDropdown.classList.toggle("is-open");
    languageButton.setAttribute("aria-expanded", String(isOpen));
  });

  languageDropdown.addEventListener("click", function (event) {
    event.stopPropagation();
  });

  document.addEventListener("click", function (event) {
    if (!languageSwitcher.contains(event.target)) {
      closeLanguageDropdown();
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      closeLanguageDropdown();
      languageButton.focus();
    }
  });
}

/* ========================================
   SIDE MENU
======================================== */

const menuToggle = document.getElementById("menuToggle");
const menuClose = document.getElementById("menuClose");
const sideMenu = document.getElementById("sideMenu");
const menuOverlay = document.getElementById("menuOverlay");

const menuLinks = document.querySelectorAll(
  ".side-menu-nav a, .menu-contact-link",
);

let lastFocusedElement = null;

/* Multilingual accessibility labels */
const menuLabels = {
  tr: {
    open: "Menüyü aç",
    close: "Menüyü kapat",
  },

  en: {
    open: "Open menu",
    close: "Close menu",
  },

  ru: {
    open: "Открыть меню",
    close: "Закрыть меню",
  },

  ar: {
    open: "فتح القائمة",
    close: "إغلاق القائمة",
  },
};

function getCurrentMenuLanguage() {
  if (currentPath.includes("/en/")) {
    return "en";
  }

  if (currentPath.includes("/ru/")) {
    return "ru";
  }

  if (currentPath.includes("/ar/")) {
    return "ar";
  }

  return "tr";
}

function getMenuLabel(type) {
  const language = getCurrentMenuLanguage();

  return menuLabels[language][type];
}

function openMenu() {
  if (!menuToggle || !sideMenu || !menuOverlay) {
    return;
  }

  closeLanguageDropdown();

  lastFocusedElement = document.activeElement;

  sideMenu.classList.add("is-open");
  menuOverlay.classList.add("is-open");
  document.body.classList.add("menu-open");

  sideMenu.setAttribute("aria-hidden", "false");
  menuOverlay.setAttribute("aria-hidden", "false");

  menuToggle.setAttribute("aria-expanded", "true");
  menuToggle.setAttribute("aria-label", getMenuLabel("close"));

  if (menuClose) {
    menuClose.focus();
  }
}

function closeMenu() {
  if (!menuToggle || !sideMenu || !menuOverlay) {
    return;
  }

  sideMenu.classList.remove("is-open");
  menuOverlay.classList.remove("is-open");
  document.body.classList.remove("menu-open");

  sideMenu.setAttribute("aria-hidden", "true");
  menuOverlay.setAttribute("aria-hidden", "true");

  menuToggle.setAttribute("aria-expanded", "false");
  menuToggle.setAttribute("aria-label", getMenuLabel("open"));

  if (
    lastFocusedElement &&
    typeof lastFocusedElement.focus === "function"
  ) {
    lastFocusedElement.focus();
  }
}

if (menuToggle && menuClose && sideMenu && menuOverlay) {
  /* Set correct label when page loads */
  menuToggle.setAttribute("aria-label", getMenuLabel("open"));

  menuToggle.addEventListener("click", function () {
    const isOpen = sideMenu.classList.contains("is-open");

    if (isOpen) {
      closeMenu();
    } else {
      openMenu();
    }
  });

  menuClose.addEventListener("click", closeMenu);

  menuOverlay.addEventListener("click", closeMenu);

  menuLinks.forEach(function (link) {
    link.addEventListener("click", closeMenu);
  });

  document.addEventListener("keydown", function (event) {
    if (
      event.key === "Escape" &&
      sideMenu.classList.contains("is-open")
    ) {
      closeMenu();
    }
  });
}

/* ========================================
   FORM SUCCESS MESSAGE
======================================== */

const urlParams = new URLSearchParams(window.location.search);
const formMessage = document.getElementById("formMessage");

if (urlParams.get("status") === "success" && formMessage) {
  formMessage.innerHTML = `
    <div style="text-align: center;">
      <div style="
        font-size: 34px;
        line-height: 1;
        margin-bottom: 12px;
      ">
        ✅
      </div>

      <strong style="
        display: block;
        margin-bottom: 8px;
        font-size: 20px;
        line-height: 1.4;
      ">
        ${messages.successTitle}
      </strong>

      <p style="
        margin: 0;
        font-size: 15px;
        line-height: 1.6;
      ">
        ${messages.successText}
      </p>
    </div>
  `;

  formMessage.style.cssText = `
    display: block;
    width: 100%;
    box-sizing: border-box;
    margin: 0 0 40px 0;
    padding: 22px;
    background-color: #eaf8ee;
    color: #205c32;
    border: 1px solid #b7dec1;
    border-left: 6px solid #28a745;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
  `;

  const firstInput = document.querySelector(
    '.contact-form input[name="full_name"]',
  );

  if (firstInput) {
    firstInput.style.marginTop = "25px";
  }

  window.history.replaceState(
    {},
    document.title,
    window.location.pathname + "#contact",
  );

  const contactSection = document.getElementById("contact");

  if (contactSection) {
    contactSection.scrollIntoView({
      behavior: "smooth",
      block: "start",
    });
  }

  setTimeout(function () {
    formMessage.style.display = "none";

    if (firstInput) {
      firstInput.style.marginTop = "0";
    }
  }, 6000);
}

/* ========================================
   BRAND CAROUSEL
======================================== */

const brandCards = document.querySelectorAll(".brand-card");
const prevBrand = document.getElementById("prevBrand");
const nextBrand = document.getElementById("nextBrand");

let currentBrand = 0;

function showBrand(index) {
  brandCards.forEach(function (card) {
    card.style.display = "none";
    card.style.opacity = "0";
  });

  brandCards[index].style.display = "flex";

  setTimeout(function () {
    brandCards[index].style.opacity = "1";
  }, 100);
}

if (brandCards.length > 0 && prevBrand && nextBrand) {
  showBrand(currentBrand);

  nextBrand.addEventListener("click", function () {
    currentBrand++;

    if (currentBrand >= brandCards.length) {
      currentBrand = 0;
    }

    showBrand(currentBrand);
  });

  prevBrand.addEventListener("click", function () {
    currentBrand--;

    if (currentBrand < 0) {
      currentBrand = brandCards.length - 1;
    }

    showBrand(currentBrand);
  });
}

/* ========================================
   CUSTOM SERVICE DROPDOWN
======================================== */

const serviceSelect = document.getElementById("service");
const serviceDropdown = document.querySelector(
  ".custom-service-select",
);
const serviceButton = document.getElementById(
  "serviceSelectButton",
);
const serviceMenu = document.getElementById("serviceOptions");
const serviceButtonText = document.getElementById(
  "serviceButtonText",
);
const serviceOptions = document.querySelectorAll(
  ".custom-service-option",
);
const contactForm = document.querySelector(
  ".premium-contact-form",
);

function closeServiceDropdown() {
  if (!serviceDropdown || !serviceButton || !serviceMenu) {
    return;
  }

  serviceDropdown.classList.remove("is-open");
  serviceButton.setAttribute("aria-expanded", "false");
  serviceMenu.setAttribute("aria-hidden", "true");
}

function openServiceDropdown() {
  if (!serviceDropdown || !serviceButton || !serviceMenu) {
    return;
  }

  serviceDropdown.classList.add("is-open");
  serviceButton.setAttribute("aria-expanded", "true");
  serviceMenu.setAttribute("aria-hidden", "false");
}

function selectServiceOption(option) {
  if (
    !serviceSelect ||
    !serviceButtonText ||
    !serviceButton ||
    !option
  ) {
    return;
  }

  const value = option.dataset.value || "";
  const label =
    option.dataset.label || option.textContent.trim();

  serviceSelect.value = value;
  serviceButtonText.textContent = label;

  serviceButton.classList.toggle(
    "has-value",
    value !== "",
  );

  serviceButton.classList.remove("is-invalid");

  serviceOptions.forEach(function (item) {
    const isSelected = item === option;

    item.classList.toggle(
      "is-selected",
      isSelected,
    );

    item.setAttribute(
      "aria-selected",
      String(isSelected),
    );
  });

  serviceSelect.dispatchEvent(
    new Event("change", {
      bubbles: true,
    }),
  );

  closeServiceDropdown();

  serviceButton.focus();
}

if (
  serviceSelect &&
  serviceDropdown &&
  serviceButton &&
  serviceMenu &&
  serviceOptions.length > 0
) {
  serviceButton.addEventListener(
    "click",
    function (event) {
      event.stopPropagation();

      if (
        serviceDropdown.classList.contains("is-open")
      ) {
        closeServiceDropdown();
      } else {
        closeLanguageDropdown();
        openServiceDropdown();
      }
    },
  );

  serviceOptions.forEach(function (option) {
    option.addEventListener("click", function () {
      selectServiceOption(option);
    });
  });

  serviceDropdown.addEventListener(
    "keydown",
    function (event) {
      const options = Array.from(serviceOptions);

      const currentIndex = options.indexOf(
        document.activeElement,
      );

      if (event.key === "Escape") {
        event.preventDefault();

        closeServiceDropdown();
        serviceButton.focus();

        return;
      }

      if (event.key === "ArrowDown") {
        event.preventDefault();

        if (
          !serviceDropdown.classList.contains("is-open")
        ) {
          openServiceDropdown();
          options[0].focus();

          return;
        }

        options[
          currentIndex < options.length - 1
            ? currentIndex + 1
            : 0
        ].focus();
      }

      if (event.key === "ArrowUp") {
        event.preventDefault();

        if (
          !serviceDropdown.classList.contains("is-open")
        ) {
          openServiceDropdown();

          options[
            options.length - 1
          ].focus();

          return;
        }

        options[
          currentIndex > 0
            ? currentIndex - 1
            : options.length - 1
        ].focus();
      }

      if (
        (event.key === "Enter" ||
          event.key === " ") &&
        document.activeElement.classList.contains(
          "custom-service-option",
        )
      ) {
        event.preventDefault();

        selectServiceOption(
          document.activeElement,
        );
      }
    },
  );

  document.addEventListener(
    "click",
    function (event) {
      if (
        !serviceDropdown.contains(event.target)
      ) {
        closeServiceDropdown();
      }
    },
  );

  if (contactForm) {
    contactForm.addEventListener(
      "submit",
      function (event) {
        if (serviceSelect.value === "") {
          event.preventDefault();

          serviceButton.classList.add(
            "is-invalid",
          );

          openServiceDropdown();

          serviceButton.focus();
        }
      },
    );
  }
}

/* ========================================
   SERVICES CAROUSEL
======================================== */

const servicesTrack =
  document.getElementById("servicesTrack");

const serviceCards = servicesTrack
  ? Array.from(
      servicesTrack.querySelectorAll(
        ".service-card",
      ),
    )
  : [];

const prevService =
  document.getElementById("prevService");

const nextService =
  document.getElementById("nextService");

const serviceCarouselStatus =
  document.getElementById(
    "serviceCarouselStatus",
  );

let currentServiceIndex = 0;

function getVisibleServiceCount() {
  if (
    window.matchMedia(
      "(max-width: 768px)",
    ).matches
  ) {
    return 1;
  }

  if (
    window.matchMedia(
      "(max-width: 1050px)",
    ).matches
  ) {
    return 2;
  }

  return 3;
}

function getMaximumServiceIndex() {
  return Math.max(
    0,
    serviceCards.length -
      getVisibleServiceCount(),
  );
}

function updateServiceCarousel() {
  if (
    !servicesTrack ||
    serviceCards.length === 0
  ) {
    return;
  }

  const visibleCount =
    getVisibleServiceCount();

  const maximumIndex =
    getMaximumServiceIndex();

  if (
    currentServiceIndex >
    maximumIndex
  ) {
    currentServiceIndex =
      maximumIndex;
  }

  if (currentServiceIndex < 0) {
    currentServiceIndex = 0;
  }

  const viewportWidth =
    servicesTrack.parentElement.clientWidth;

  const cardWidth =
    viewportWidth / visibleCount;

  /*
   * LTR pages move the track to the left.
   * Arabic RTL moves the track to the right.
   */
  const isArabic =
    currentPath.includes("/ar/");

  const translateAmount =
    currentServiceIndex * cardWidth;

  servicesTrack.style.transform =
    isArabic
      ? `translateX(${translateAmount}px)`
      : `translateX(-${translateAmount}px)`;

  if (serviceCarouselStatus) {
    const firstVisible =
      currentServiceIndex + 1;

    const lastVisible = Math.min(
      currentServiceIndex +
        visibleCount,
      serviceCards.length,
    );

    let serviceCountLabel =
      "hizmet";

    if (
      currentPath.includes("/en/")
    ) {
      serviceCountLabel =
        "services";
    } else if (
      currentPath.includes("/ru/")
    ) {
      serviceCountLabel =
        "услуг";
    } else if (
      currentPath.includes("/ar/")
    ) {
      serviceCountLabel =
        "خدمات";
    }

    serviceCarouselStatus.textContent =
      `${firstVisible}–${lastVisible} / ${serviceCards.length} ${serviceCountLabel}`;
  }
}

function showNextServices() {
  const maximumIndex =
    getMaximumServiceIndex();

  if (
    currentServiceIndex >=
    maximumIndex
  ) {
    currentServiceIndex = 0;
  } else {
    currentServiceIndex += 1;
  }

  updateServiceCarousel();
}

function showPreviousServices() {
  const maximumIndex =
    getMaximumServiceIndex();

  if (currentServiceIndex <= 0) {
    currentServiceIndex =
      maximumIndex;
  } else {
    currentServiceIndex -= 1;
  }

  updateServiceCarousel();
}

if (
  servicesTrack &&
  serviceCards.length > 0 &&
  prevService &&
  nextService
) {
  nextService.addEventListener(
    "click",
    showNextServices,
  );

  prevService.addEventListener(
    "click",
    showPreviousServices,
  );

  let serviceResizeTimer;

  window.addEventListener(
    "resize",
    function () {
      clearTimeout(
        serviceResizeTimer,
      );

      serviceResizeTimer =
        setTimeout(function () {
          const maximumIndex =
            getMaximumServiceIndex();

          if (
            currentServiceIndex >
            maximumIndex
          ) {
            currentServiceIndex =
              maximumIndex;
          }

          updateServiceCarousel();
        }, 120);
    },
  );

  updateServiceCarousel();
}

/* ========================================
   MULTILINGUAL FORM VALIDATION MESSAGES
======================================== */

const validationMessages = {
  tr: {
    required: "Lütfen bu alanı doldurun.",
    email: "Lütfen geçerli bir e-posta adresi girin.",
    phone: "Lütfen geçerli bir telefon numarası girin.",
  },

  en: {
    required: "Please fill out this field.",
    email: "Please enter a valid email address.",
    phone: "Please enter a valid phone number.",
  },

  ru: {
    required: "Пожалуйста, заполните это поле.",
    email: "Пожалуйста, введите корректный адрес электронной почты.",
    phone: "Пожалуйста, введите корректный номер телефона.",
  },

  ar: {
    required: "يرجى ملء هذا الحقل.",
    email: "يرجى إدخال عنوان بريد إلكتروني صالح.",
    phone: "يرجى إدخال رقم هاتف صالح.",
  },
};

function getValidationLanguage() {
  if (currentPath.includes("/en/")) return "en";
  if (currentPath.includes("/ru/")) return "ru";
  if (currentPath.includes("/ar/")) return "ar";

  return "tr";
}

const validationLanguage = getValidationLanguage();

const formFields = document.querySelectorAll(
  ".premium-contact-form input, .premium-contact-form textarea, .premium-contact-form select",
);

formFields.forEach(function (field) {
  field.addEventListener("invalid", function () {
    field.setCustomValidity("");

    /* Required field */
    if (field.validity.valueMissing) {
      field.setCustomValidity(
        validationMessages[validationLanguage].required,
      );

      return;
    }

    /* Invalid email */
    if (
      field.type === "email" &&
      field.validity.typeMismatch
    ) {
      field.setCustomValidity(
        validationMessages[validationLanguage].email,
      );

      return;
    }

    /* Invalid telephone pattern */
    if (
      field.type === "tel" &&
      field.validity.patternMismatch
    ) {
      field.setCustomValidity(
        validationMessages[validationLanguage].phone,
      );
    }
  });

  /* Remove old error as soon as user edits */
  field.addEventListener("input", function () {
    field.setCustomValidity("");
  });

  field.addEventListener("change", function () {
    field.setCustomValidity("");
  });
});
