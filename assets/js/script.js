document.querySelector("form").addEventListener("submit", function(e) {
    let nom = document.querySelector("input[name='nom']").value.trim();
    let prenom = document.querySelector("input[name='prenom']").value.trim();

    if(nom.length == "" || prenom.length == "") {
        alert("Veuillez remplir les champs Nom et Prénom !");
        e.preventDefault();
    }
});