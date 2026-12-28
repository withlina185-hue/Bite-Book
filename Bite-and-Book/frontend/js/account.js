/*Leena Nofal*/


"use strict";

const panels = document.querySelectorAll(".account-content > section");
const navigation = document.querySelectorAll(".profile [data-panel]");

function showPanel(id) {
  let active = "overview";

  for (const panel of panels) {
    if (panel.id === id) {
      active = id;
      break;
    }
  }

  for (const panel of panels) {
    panel.hidden = panel.id !== active;
  }

  for (const button of navigation) {
    if (button.dataset.panel === active) {
      button.setAttribute("aria-pressed", "true");
    } else {
      button.setAttribute("aria-pressed", "false");
    }
  }
}

document.addEventListener("click", function (event) {
  const button = event.target.closest("[data-panel]");

  if (button === null) {
    return;
  }

  const panel = button.dataset.panel;
  location.hash = panel;

  for (const tab of navigation) {
    if (tab.dataset.panel === panel) {
      if (tab !== button) {
        tab.focus();
      }
      break;
    }
  }
});

window.addEventListener("hashchange", function () {
  showPanel(location.hash.slice(1));
});

showPanel(location.hash.slice(1));
