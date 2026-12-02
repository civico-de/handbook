// Draws each ```mermaid block of a handbook page as a diagram and keeps its
// source below it as text; a block that fails to draw stays text with a note.
(function () {
  "use strict";

  const blocks = document.querySelectorAll(".handbook-content pre > code.language-mermaid");
  if (blocks.length === 0) {
    return;
  }
  window.mermaid.initialize({
    startOnLoad: false,
    securityLevel: "strict",
    theme: "neutral",
    // Mermaid 12 defaults to ELK and the "neo" look; these keep the contrast-checked look.
    layout: "dagre",
    look: "classic",
    // The page shows its own note; Mermaid would add an error graphic to the body.
    suppressErrorRendering: true,
  });
  blocks.forEach((code, index) => draw(code, `handbook-diagram-${index}`));

  async function draw(code, id) {
    const pre = code.parentElement;
    let svg;
    try {
      ({ svg } = await window.mermaid.render(id, code.textContent));
    } catch (error) {
      const note = document.createElement("p");
      note.className = "handbook-diagram-error";
      note.textContent = ts("This diagram could not be drawn: %1", {
        1: error.message,
        domain: "handbook",
      });
      pre.before(note);
      return;
    }
    // Mermaid's strict mode has sanitised the SVG; the HTML parser runs no script.
    const parsed = new DOMParser().parseFromString(svg, "text/html").body.firstElementChild;
    const figure = document.createElement("figure");
    figure.className = "handbook-diagram";
    figure.append(document.importNode(parsed, true));
    const details = document.createElement("details");
    details.className = "handbook-diagram-source";
    const summary = document.createElement("summary");
    summary.textContent = ts("Diagram as text", { domain: "handbook" });
    pre.replaceWith(figure);
    details.append(summary, pre);
    figure.after(details);
  }
})();
