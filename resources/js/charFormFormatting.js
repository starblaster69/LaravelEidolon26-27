console.log("Form Formatting loaded.")

window.onload = function() {
    console.log("Form function has been triggered.");

    phraseFormatter();
    featsFormatter();

    let resDisContainer = document.getElementById("resDisContainer");
    resDisContainer.addEventListener("change", resDisExcluder)

    let statsContainer = document.getElementById("statsContainer");
    statsContainer.addEventListener("change", statsExcluder)
}

function phraseFormatter(){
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

function featsFormatter() {
    let featsString = document.getElementById('featsRaw').textContent;
    let featsContainer = document.getElementById('featsContainer');

    featsContainer.removeChild(document.getElementById('featsRaw'));

    if (featsString) {
        let feats = featsString.split("--")

        let i = 1;
        for (const feat of feats) {
            let label = document.createElement("label");
            label.setAttribute("for", `feat${i}`);
            label.innerText = feat;

            let input = document.createElement("input");
            input.setAttribute("type", "text");
            input.setAttribute("id", `feat${i}`);
            input.setAttribute("name", `feat${i}`);

            featsContainer.appendChild(label);
            featsContainer.appendChild(input);
            i++;
        }
    } else {console.log("No feet here!")}
}

function resDisExcluder(){
    let resonant = document.getElementById("resonant");
    let dissonant = document.getElementById("dissonant");

    for (const option of dissonant.options) {option.disabled = false}
    for (const option of resonant.options) {option.disabled = false}

    dissonant.options[resonant.selectedIndex].disabled = true;
    resonant.options[dissonant.selectedIndex].disabled = true;
}

function statsExcluder(e) {
    let changedStat = e.target;

    let pow = document.getElementById("pow");
    let ele = document.getElementById("ele");
    let gen = document.getElementById("gen");
    let glam = document.getElementById("glam");
    let biz = document.getElementById("biz");
    let stats = [pow, ele, gen, glam, biz];

    for (const stat of stats) {
        for (const option of stat.options) {
            switch (option.index) {
                case pow.selectedIndex :
                case ele.selectedIndex :
                case gen.selectedIndex :
                case glam.selectedIndex :
                case biz.selectedIndex :
                    option.disabled = true;
                    break;
                default:
                    option.disabled = false;
            }
        }
        stat.options[stat.selectedIndex].disabled = false;
        stat.options[0].disabled = false;
        changedStat.options[changedStat.selectedIndex].disabled = false;
    }

}
