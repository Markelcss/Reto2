// Variables globales
const selectedSpanish = document.getElementById("esp");
const selectedEnglish = document.getElementById("eng");

// Obtener todos los elementos con idiomas
const allSpanish = document.getElementsByClassName("es");
const allEnglish = document.getElementsByClassName("en");

// Funciones para mostrar/ocultar
function showSpanish() {
  for (let i = 0; i < allSpanish.length; i++) {
    allSpanish[i].style.display = "inline";
  }
  for (let i = 0; i < allEnglish.length; i++) {
    allEnglish[i].style.display = "none";
  }
  if (selectedSpanish) selectedSpanish.classList.add("langSelected");
  if (selectedEnglish) selectedEnglish.classList.remove("langSelected");
  // Cambiar texto del selector de idioma
  const idiomaActual = document.querySelector(".idioma-actual");
  if (idiomaActual) idiomaActual.textContent = "🇪🇸  Español ";
  localStorage.setItem("language", "es");
  
  // Actualizar opciones del select
  updateSelectOptions("es");
}

function showEnglish() {
  for (let i = 0; i < allSpanish.length; i++) {
    allSpanish[i].style.display = "none";
  }
  for (let i = 0; i < allEnglish.length; i++) {
    allEnglish[i].style.display = "inline";
  }
  if (selectedEnglish) selectedEnglish.classList.add("langSelected");
  if (selectedSpanish) selectedSpanish.classList.remove("langSelected");
  // Cambiar texto del selector de idioma
  const idiomaActual = document.querySelector(".idioma-actual");
  if (idiomaActual) idiomaActual.textContent = "🇬🇧 English ";
  localStorage.setItem("language", "en");
  
  // Actualizar opciones del select
  updateSelectOptions("en");
}

// Actualizar opciones del select según idioma
function updateSelectOptions(lang) {
  const tipoUsuarioSelect = document.getElementById("tipo_usuario");
  if (!tipoUsuarioSelect) return;
  
  const options = tipoUsuarioSelect.querySelectorAll("option");
  options.forEach(option => {
    if (option.value === "") {
      // Opción placeholder
      option.textContent = lang === "es" ? "Selecciona un tipo" : "Select a type";
    } else {
      // Opciones con datos
      option.textContent = option.getAttribute("data-" + lang) || option.textContent;
    }
  });
}

// Event listeners
document.addEventListener("DOMContentLoaded", function() {
  // Recuperar idioma guardado
  const savedLang = localStorage.getItem("language") || "es";
  
  if (savedLang === "en") {
    showEnglish();
  } else {
    showSpanish();
  }
  
  // Agregar listeners a los botones
  const opcionesIdioma = document.querySelectorAll(".idioma-opcion");
  opcionesIdioma.forEach(function(opcion) {
    opcion.addEventListener("click", function(e) {
      e.preventDefault();
      const lang = this.getAttribute("data-lang");
      if (lang === "en") {
        showEnglish();
      } else {
        showSpanish();
      }
    });
  });
});
