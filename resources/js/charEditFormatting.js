console.log("Show Formatting loaded.")

window.onload = function() {
    console.log("Show function has been triggered.");

    resDisFormatter();

    let resDisContainer = document.getElementById("resDisContainer");
    resDisContainer.addEventListener("change", resDisExcluder)

    let statsContainer = document.getElementById("statsContainer");
    statsContainer.addEventListener("change", statsExcluder)

    const deleteButton = document.getElementById("deleteItem");
    deleteButton.addEventListener('click', async () => postDeleter())
};

function resDisFormatter() {
    let resContainer = document.getElementById("resContainer");
    let resonantCard = document.getElementById("resonantCard");
    let resonant = document.getElementById(`${resonantCard.textContent} R`);

    let selectedRes = document.createAttribute("selected");
    resonant.setAttributeNode(selectedRes);
    resContainer.removeChild(resonantCard);

    let disContainer = document.getElementById("disContainer");
    let dissonantCard = document.getElementById("dissonantCard");
    let dissonant = document.getElementById(`${dissonantCard.textContent} D`);

    let selectedDis = document.createAttribute("selected");
    dissonant.setAttributeNode(selectedDis);
    disContainer.removeChild(dissonantCard);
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
        stat.options[1].disabled = false;
        changedStat.options[changedStat.selectedIndex].disabled = false;
    }
}

async function postDeleter(){
    const charId = document.getElementById("characterId").value;
    console.log(charId);
    try {
        const response = await fetch(`/characters/${charId}`, {
            method: 'DELETE',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        console.log('Post successfully deleted!');
    } catch (error) {
        console.error('Error deleting post:', error);
        alert('Failed to delete item.');
    }
}
