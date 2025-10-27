// Add your own projects below!
const projects = [
  {
    name: "Tagebuch",
    description: "Tagebuch mit Stimmungserfassung",
    url: "tagebuch.html"
  },
  {
    name: "Zahlenraten",
    description: "Rate die richtige Zahl",
    url: "zahlenraten.html"
  },
  {
    name: "Rezeptbuch",
    description: "Rezepte speichern und verwalten",
    url: "rezeptbuch.html"
  },
  {
    name: "Notenübersicht",
    description: "Schulnoten verwalten und Schnitt berechnen",
    url: "notenubersicht.html"
  },
  {
    name: "ToDo Liste",
    description: "Einfache Aufgabenverwaltung",
    url: "todo.html"
  },
  {
    name: "Rechner",
    description: "Taschenrechner für Grundrechenarten",
    url: "rechner.html"
  }
];

const projekteList = document.getElementById("projekte-list");
projekteList.innerHTML = "";
projects.forEach(project => {
  const card = document.createElement("div");
  card.className = "project-card";
  if (project.url && project.url !== "#") {
    const link = document.createElement("a");
    link.href = project.url;
    link.style.textDecoration = "none";
    link.style.color = "inherit";
    link.tabIndex = 0;
    link.appendChild(card);
    card.innerHTML = `
      <h3>${project.name}</h3>
      <p>${project.description}</p>
    `;
    projekteList.appendChild(link);
  } else {
    card.innerHTML = `
      <h3>${project.name}</h3>
      <p>${project.description}</p>
    `;
    projekteList.appendChild(card);
  }
});