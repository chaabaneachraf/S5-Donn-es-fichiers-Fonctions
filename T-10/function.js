function calculerSomme(tableau) {
    let somme = 0;
    for (let i = 0; i < tableau.length; i++) {
        somme += tableau[i];
    }
    return somme;
}


function calculerMoyenne(tableau) {
    let somme = calculerSomme(tableau);
    return somme / tableau.length;
}

let notes = [12, 14, 16];
console.log("Moyenne calculée : " + calculerMoyenne(notes));