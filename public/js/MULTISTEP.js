let currentStep = 0;
const steps = document.querySelectorAll(".step");
const dots = document.querySelectorAll(".dot");

function showStep(stepIndex) {
    steps.forEach((step, i) => {
        step.classList.toggle("active", i === stepIndex);
        dots[i].classList.toggle("active", i === stepIndex);
    });
}

function nextStep(e) {
    e.preventDefault();
    if (currentStep < steps.length - 1) {
        currentStep++;
        showStep(currentStep);
    }
}

function prevStep(e) {
    e.preventDefault();
    if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
    }
}
// chọn option
const optionsss = document.querySelectorAll(".option");
optionsss.forEach((option) => {
    option.addEventListener("click", () => {
        option.classList.toggle("active");
    });
});

// chỉ chọn 1 option
const optionss = document.querySelectorAll(".optionn");
optionss.forEach((optionn) => {
    optionn.addEventListener("click", () => {
        optionss.forEach((o) => o.classList.remove("active"));
        optionn.classList.add("active");
    });
});

const levelss = document.querySelectorAll(".level");
let selectedLevel = null;

levelss.forEach((level) => {
    level.addEventListener("click", () => {
        levelss.forEach((l) => l.classList.remove("active"));
        level.classList.add("active");
        selectedLevel = level.dataset.level;
    });
});

// document.getElementById("nextBtn").addEventListener("click", () => {
//     if (!selectedLevel) {
//         alert("Please select your English level before continuing.");
//     } else {
//         alert("You selected: " + selectedLevel);
//     }
// });

// function finish() {
//     alert("Form completed!");
// }
