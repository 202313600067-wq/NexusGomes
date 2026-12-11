
function aplicarMascaraCPF(input) {
    if (!input) return;
    input.addEventListener("input", () => {
        let v = input.value.replace(/\D/g, "").slice(0, 11);
        v = v.replace(/(\d{3})(\d)/, "$1.$2");
        v = v.replace(/(\d{3})(\d)/, "$1.$2");
        v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
        input.value = v;
    });
}

function aplicarMascaraCEP(input) {
    if (!input) return;
    input.addEventListener("input", () => {
        let v = input.value.replace(/\D/g, "").slice(0, 8);
        v = v.replace(/(\d{5})(\d)/, "$1-$2");
        input.value = v;
    });
}

function searchProducts() {
    const searchBar = document.getElementById("search-bar");
    if (!searchBar) return;

    const searchTerm = searchBar.value.toLowerCase();
    const cards = document.querySelectorAll(".card-produto");

    cards.forEach(card => {
        const productName = card.querySelector("h3").textContent.toLowerCase();
        
        if (productName.includes(searchTerm)) {
            card.style.display = "block"; 
        } else {
            card.style.display = "none";  
        }
    });
}

window.addEventListener("load", () => {
    aplicarMascaraCPF(document.getElementById("cpf"));
    
    aplicarMascaraCEP(document.getElementById("cep"));
});
