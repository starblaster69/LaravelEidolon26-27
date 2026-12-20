console.log("Form Formatting loaded.")

window.onload = function() {
    console.log("Form function has been triggered.");

    let phrase = document.getElementById('phraseRaw').textContent;
    let phraseContainer = document.getElementById('phraseContainer');

    const splitter = new RegExp(/_[123]_/g);
    let phraseSections = phrase.split(splitter);

    phraseContainer.removeChild(document.getElementById('phraseRaw'));

    let end = document.createElement("span");
    end.innerText = phraseSections.splice(-1, 1).toString();

    let i = 1;
    for (const phraseSection of phraseSections) {
        let label = document.createElement("label");
        label.setAttribute("for", `blank${i}`);
        label.innerText = phraseSection;

        let input = document.createElement("input");
        input.setAttribute("type", "text");
        input.setAttribute("id", `blank${i}`);
        input.setAttribute("name", `blank${i}`);

        phraseContainer.appendChild(label);
        phraseContainer.appendChild(input);
        i++
    }
    phraseContainer.appendChild(end);
}


