const card = document.getElementById("flashcard");
const editBtn = document.getElementById("editBtn");
const deleteBtn = document.getElementById("deleteBtn");

// Mặt trước
const wordEn = document.getElementById("word_en");
const posEn = document.getElementById("pos_en");
const exampleEn = document.getElementById("example_en");
const definitionEn = document.getElementById("definition_en");

// Mặt sau (ban đầu để rỗng)
const wordVn = document.getElementById("meaning_vn");
const posVn = document.getElementById("pos_vn");
const exampleVn = document.getElementById("example_vn");
const definitionVn = document.getElementById("definition_vn");

// API dịch
async function translateText(text) {
    if (!text.trim()) return ""; // Nếu rỗng thì bỏ qua
    let res = await fetch("https://libretranslate.de/translate", {
        method: "POST",
        body: JSON.stringify({
            q: text,
            source: "en",
            target: "vi",
            format: "text",
        }),
        headers: {
            "Content-Type": "application/json",
        },
    });
    let data = await res.json();
    return data.translatedText;
}

// Hàm dịch toàn bộ
async function translateCard() {
    wordVn.innerText = await translateText(wordEn.innerText);
    posVn.innerText = await translateText(posEn.innerText);
    exampleVn.innerText = await translateText(exampleEn.innerText);
    definitionVn.innerText = await translateText(definitionEn.innerText);
}

// Khi click lật thẻ
card.addEventListener("click", async (e) => {
    if (e.target.closest(".controls")) return;

    card.classList.toggle("is-flipped");

    // Nếu lật sang mặt sau → dịch ngay
    if (card.classList.contains("is-flipped")) {
        await translateCard();
    }
});

// Nút sửa
editBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    alert("Chỉnh sửa thẻ");
});

// Nút xóa
deleteBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    if (confirm("Xóa thẻ này?")) card.remove();
});
