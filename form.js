
/*Recuperation des champs saisi */
document.addEventListener("DOMContentLoaded", function () {
    const isbn = document.getElementById("isbn");
    const auteur = document.getElementById("auteur");
    const annee = document.getElementById("annee");
    const editeur = document.getElementById("editeur");

    function updateFieldStates() {
        // On verifie si le isbn a une valeur
        const Isbn_is_filled = isbn.value.trim() !== "";
        // On verfir si un des autres champs a une valeur
        const Other_fields_arefilled = auteur.value.trim() !== "" ||
                                     annee.value.trim() !== "" ||
                                     editeur.value.trim() !== "";

        if (Isbn_is_filled) {
            // Ici on verifie Si le isbn est bien rempli
            if (!auteur.disabled) { auteur.value = ""; auteur.disabled = true; }
            if (!annee.disabled) { annee.value = ""; annee.disabled = true; }
            if (!editeur.disabled) { editeur.value = ""; editeur.disabled = true; }
            // On S'assure que isbn est activé (au cas où il aurait été désactivé avant)
            isbn.disabled = false;
        } else if (Other_fields_arefilled) {
            // Si un des autres champs est rempli
            if (!isbn.disabled) { isbn.value = ""; isbn.disabled = true; }
            // On S'assure que les autres champs sont activés
            auteur.disabled = false;
            annee.disabled = false;
            editeur.disabled = false;
        } else {
            // Dans le cas ou tous les champs sont vides
            isbn.disabled = false;
            auteur.disabled = false;
            annee.disabled = false;
            editeur.disabled = false;
        }
    }

    // On fait l'attachement de la fonction à chaque champ
    isbn.addEventListener("input", updateFieldStates);
    auteur.addEventListener("input", updateFieldStates);
    annee.addEventListener("input", updateFieldStates);
    editeur.addEventListener("input", updateFieldStates);

    // Appeler la fonction une fois au chargement pour gérer les cas ou les champs sont déjà rempli
    updateFieldStates();
});
