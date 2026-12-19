console.log("Form Formatting loaded.")

window.onload = function() {
    console.log("Form function has been triggered.");

    let phrase = document.getElementById('phraseRaw').textContent;
    console.log(phrase);
    let phraseSections = phrase.split("_1_");
    console.log(phraseSections);
}


