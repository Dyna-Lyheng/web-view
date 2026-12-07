
function copyToClipboard(element) {
    const text = element.parentElement.querySelector(".copy-text div").innerText.trim();
    navigator.clipboard.writeText(text).then(() => {
        showCopyMessage(text);
    }).catch(err => console.error("Failed to copy text:", err));
}

function copyFullAddress() {
    let fullAddressElements = document.querySelectorAll(".copy-all-address div");
    let fullAddressText = Array.from(fullAddressElements).map(div => div.innerText.trim()).join(", ");
    navigator.clipboard.writeText(fullAddressText).then(() => {
        showCopyMessage(fullAddressText);
    }).catch(err => console.error("Failed to copy full address:", err));
}

function showCopyMessage(text) {
    document.getElementById("copied-text").textContent = text;
    const copyMessage = document.getElementById("copy-message");
    copyMessage.classList.remove("hidden");
    copyMessage.style.top = "-40rem";
        setTimeout(() => {
            copyMessage.style.top = "0.5rem";
        }, 50);
        setTimeout(() => {
            copyMessage.classList.add("hidden");
            copyMessage.style.top = "0";
        }, 2000);
}