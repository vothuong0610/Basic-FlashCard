// Nút mũi tên xổ xuống chung cho tất cả các deck và card

document.querySelectorAll(".arrow-btn").forEach((arrowBtn) => {
    const arrowIcon = arrowBtn.querySelector("i");
    const dropdownForm = arrowBtn.closest(".deck-form").nextElementSibling;

    arrowBtn.addEventListener("click", () => {
        dropdownForm.classList.toggle("show");

        arrowIcon.classList.toggle("fa-chevron-down");
        arrowIcon.classList.toggle("fa-chevron-up");
    });
});

const fcCard = document.getElementById("fc_flashcard");
const fcEditBtn = document.getElementById("fc_editBtn");
const fcDeleteBtn = document.getElementById("fc_deleteBtn");

// Mặt trước
const fcWordEn = document.getElementById("fc_word_en");
const fcPosEn = document.getElementById("fc_pos_en");
const fcExampleEn = document.getElementById("fc_example_en");
const fcDefinitionEn = document.getElementById("fc_definition_en");

// Mặt sau
const fcWordVn = document.getElementById("fc_meaning_vn");
const fcPosVn = document.getElementById("fc_pos_vn");
const fcExampleVn = document.getElementById("fc_example_vn");
const fcDefinitionVn = document.getElementById("fc_definition_vn");

// API dịch
async function fcTranslateText(text) {
    if (!text.trim()) return "";
    let res = await fetch("https://libretranslate.de/translate", {
        method: "POST",
        body: JSON.stringify({
            q: text,
            source: "en",
            target: "vi",
            format: "text",
        }),
        headers: { "Content-Type": "application/json" },
    });
    let data = await res.json();
    return data.translatedText;
}

// Dịch toàn bộ
async function fcTranslateCard() {
    fcWordVn.innerText = await fcTranslateText(fcWordEn.innerText);
    fcPosVn.innerText = await fcTranslateText(fcPosEn.innerText);
    fcExampleVn.innerText = await fcTranslateText(fcExampleEn.innerText);
    fcDefinitionVn.innerText = await fcTranslateText(fcDefinitionEn.innerText);
}

// Lật thẻ
document.addEventListener("DOMContentLoaded", () => {
    const fcCards = document.querySelectorAll(".fc-card");

    fcCards.forEach((card) => {
        card.addEventListener("click", async (e) => {
            // Nếu bấm vào vùng nút (sửa, xóa) thì không lật
            if (e.target.closest(".fc-controls")) return;

            // Lật thẻ
            card.classList.toggle("fc-flipped");

            // Nếu muốn có hiệu ứng dịch nghĩa (tùy chọn)
            if (card.classList.contains("fc-flipped")) {
                await fcTranslateCard(card);
            }
        });
    });

    // Hàm mô phỏng dịch nghĩa hoặc hiệu ứng bổ sung
    async function fcTranslateCard(card) {
        const word = card.querySelector("#fc_word_en")?.textContent?.trim();
        const meaningEl = card.querySelector("#fc_meaning_vn");

        if (word && meaningEl) {
            // Hiệu ứng nhỏ cho mặt sau khi lật
            meaningEl.style.opacity = 0;
            await new Promise((resolve) => setTimeout(resolve, 200));
            meaningEl.style.opacity = 1;

            // (Tùy chọn) Nếu bạn có API dịch, có thể gọi tại đây
            // const translated = await fetchTranslate(word);
            // meaningEl.textContent = translated;
        }
    }

    // (Tuỳ chọn) Ví dụ hàm dịch API
    // async function fetchTranslate(text) {
    //     const response = await fetch(`/api/translate?text=${encodeURIComponent(text)}`);
    //     const data = await response.json();
    //     return data.translation;
    // }
});

// Hiện tên file khi chọn
// const fileInput = document.getElementById("fileInput");
// const uploadText = document.getElementById("uploadText");
// fileInput.addEventListener("change", function () {
//     if (fileInput.files.length > 0) {
//         uploadText.textContent = "Selected file: " + fileInput.files[0].name;
//     }
// });

function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("collapsed");
}

// nút bật tắt thêm định nghĩa thêm ví dụ
const toggleInput = document.getElementById("toggleInput");
const inputBox = document.getElementById("inputBox");

toggleInput.addEventListener("change", () => {
    inputBox.style.display = toggleInput.checked ? "block" : "none";
});

// // Nút "Create new deck" ở trang Home
// document.getElementById("btnCreateDeck").addEventListener("click", () => {
//   document
//     .querySelectorAll(".page")
//     .forEach((p) => p.classList.remove("active"));
//   document.getElementById("newDeck").classList.add("active");
//   document
//     .querySelectorAll(".menu li")
//     .forEach((i) => i.classList.remove("active"));
//   document.querySelector('[data-page="newDeck"]').classList.add("active");
// });
