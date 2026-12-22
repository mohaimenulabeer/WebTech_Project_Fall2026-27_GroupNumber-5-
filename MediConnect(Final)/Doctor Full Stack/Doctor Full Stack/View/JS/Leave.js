function updateCharCount()
{
    let reason = document.getElementById("reason").value;
    document.getElementById("charCount").textContent = reason.length + " / 300 characters";
}
