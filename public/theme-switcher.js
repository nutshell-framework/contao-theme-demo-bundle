// Theme-Switcher als Swatch-Dock (Demo-only).
// Inspiriert von Max Böck (https://mxb.dev/blog/color-theme-switcher/),
// reduziert auf ein immer sichtbares Dock ohne Öffnen/Schließen.
//
// "Original" = leerer Key: entfernt data-theme komplett, sodass das :root des
// Themes (default.css) greift. Es gibt dafür keinen eigenen Paletten-Block.

const SELECTORS = {
  picker: '.js-themepicker',
  themeSelectBtn: '.js-themepicker-themeselect',
}
const CLASSES = {
  active: 'is-active',
}
const THEME_STORAGE_KEY = 'theme'

class ThemePicker {
  constructor() {
    // '' = Original (kein data-theme)
    this.activeTheme = ''
    this.hasLocalStorage = typeof Storage !== 'undefined'
    this.themeSelectBtns = Array.from(
      document.querySelectorAll(SELECTORS.themeSelectBtn)
    )

    this.init()
  }

  init() {
    this.captureOriginalColors()

    const stored = this.getStoredPreference()
    if (stored) {
      this.activeTheme = stored
    }

    this.setActiveItem()
    this.bindEvents()
  }

  // Friert die echten Default-Farben des Themes (ohne data-theme) als
  // --swatch-orig-* ein, damit der „Original"-Swatch sie unabhängig vom gerade
  // aktiven Theme anzeigen kann. Nutzt nur den generischen Variablen-Vertrag
  // (--color-text / --color-brand / --color-brand-dark) – theme-unabhängig.
  captureOriginalColors() {
    const root = document.documentElement
    const prev = root.getAttribute('data-theme')
    root.removeAttribute('data-theme')

    // Probe-Element: löst die var()-Ketten zu konkreten rgb()-Werten auf.
    const probe = document.createElement('span')
    probe.style.cssText =
      'position:absolute;visibility:hidden;pointer-events:none;' +
      'color:var(--color-text);' +
      'background-color:var(--color-brand);' +
      'border-color:var(--color-brand-dark)'
    document.body.appendChild(probe)

    const cs = getComputedStyle(probe)
    root.style.setProperty('--swatch-orig-text', cs.color)
    root.style.setProperty('--swatch-orig-primary', cs.backgroundColor)
    root.style.setProperty('--swatch-orig-secondary', cs.borderColor)

    document.body.removeChild(probe)

    if (prev) {
      root.setAttribute('data-theme', prev)
    }
  }

  bindEvents() {
    this.themeSelectBtns.forEach((btn) => {
      // alle Buttons binden – auch den mit leerem data-theme (Original)
      btn.addEventListener('click', () => this.setTheme(btn.dataset.theme || ''))
    })
  }

  getStoredPreference() {
    if (this.hasLocalStorage) {
      return localStorage.getItem(THEME_STORAGE_KEY)
    }
    return false
  }

  setActiveItem() {
    this.themeSelectBtns.forEach((btn) => {
      const isActive = (btn.dataset.theme || '') === this.activeTheme

      btn.parentNode.classList.toggle(CLASSES.active, isActive)
      btn.setAttribute('aria-pressed', String(isActive))
    })
  }

  setTheme(id) {
    this.activeTheme = id

    if (id) {
      document.documentElement.setAttribute('data-theme', id)
      if (this.hasLocalStorage) {
        localStorage.setItem(THEME_STORAGE_KEY, id)
      }
    } else {
      // Original: Attribut entfernen -> :root des Themes greift
      document.documentElement.removeAttribute('data-theme')
      if (this.hasLocalStorage) {
        localStorage.removeItem(THEME_STORAGE_KEY)
      }
    }

    this.setActiveItem()
  }
}

if (window.CSS && CSS.supports('color', 'var(--fake-var)')) {
  if (document.querySelector(SELECTORS.picker)) {
    new ThemePicker()
  }
}
