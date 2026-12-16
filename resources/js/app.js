let characterCount = 0;
// const area = document.getElementById("description");
// area.addEventListener("input", () => {
//     characterCount = area.value.length;

//     document.getElementById("character-count").textContent =
//         characterCount + "/" + 200;
// });

const form = document.getElementById("dogform");
const deleteButton = document.getElementById("buttonDel");

// Keep the selected dog available to the delete button handler.
let selectedDog = null;

document.querySelectorAll(".checked").forEach((dog) => {
    dog.addEventListener("change", () => {
        selectedDog = {
            id: dog.dataset.id,
            name: dog.dataset.name,
            date: dog.dataset.birth_date,
            weight: dog.dataset.weight_kg,
            size: dog.dataset.size_cm,
            rabiesVaccinated: dog.dataset.rabiesVaccinated,
            breed: dog.dataset.breed,
            description: dog.dataset.description,
        };
        document.getElementById("id").value = selectedDog.id;
        document.getElementById("name").value = selectedDog.name;
        document.getElementById("birth_date").value = selectedDog.date;
        document.getElementById("weight_kg").value = selectedDog.weight;
        document.getElementById("size_cm").value = selectedDog.size;
        document.querySelector(
            'input[name="rabies_vaccinated"][value="0"]',
        ).checked = selectedDog.rabiesVaccinated === "0";
        document.querySelector(
            'input[name="rabies_vaccinated"][value="1"]',
        ).checked = selectedDog.rabiesVaccinated === "1";
        document.getElementById("breed").value = selectedDog.breed;
        document.getElementById("description").value = selectedDog.description;

        form.action = "/dogs/update";
        deleteButton.classList.remove("deleteButton");
    });
});

// The feeding plan page also loads this script and has no delete button.
if (deleteButton) {
    deleteButton.addEventListener("click", () => {
        if (!selectedDog) {
            return;
        }

        const confirmed = confirm("Do you really want to delete " + selectedDog.name + "?");
        if (confirmed) {
            form.action = "/dogs/delete";
            form.requestSubmit();
        }
    });
}
