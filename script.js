
//controle de formulaire 
var regexnom_prenom =/^[A-Za-zÀ-ÖØ-öø-ÿ' -]+$/; //regex pour nom et prenom uniquement lettres
const regexcin = /^\d{8}$/;// regex pour CIN uniquement 8 chiffres
const regxemail = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;// regex pour email
const regexassoc = /^[A-Za-zÀ-ÖØ-öø-ÿ0-9' .-]+$/;//regex pour nom et adr d'association uniquement lettres et chiffres
const regexidentifiant = /^\$[A-Z]{3}\d{2}$/;// regex pour identifiant d'association Un dollar sous la forme de :$ + 3 lettres majuscules + 2 chiffres
const regexpseudo = /^[A-Za-z]{3,}$/;// regex pour pseudo uniquement lettres et au moins 3 caractères
const regexmdp = /^[A-Za-z0-9]{8}[#\$]$/;// regex pour mdp Au moins huit lettres ou chiffres, et se terminant par $ ou # 
const regextitle=/^[A-Za-zÀ-ÖØ-öø-ÿ' -]+$/
const regexdesc=/^[A-Za-zÀ-ÖØ-öø-ÿ0-9' -]+$/;
const regexmontant=/^\d+(\.\d{1,2})?$/;
const regexdate=/^\d{4}-\d{2}-\d{2}$/;




function verifform_insc_assoc(){
    //if(document.getElementById("vnom").value==""){alert("veuillez entrer votre nom");return false;}
    if (regexnom_prenom.test(document.getElementById("vnoma").value) == false) {
        alert("Le nom doit contenir uniquement des lettres.");
        document.getElementById("vnom").style.borderColor = "red";
        return false;
    }
    if (regexnom_prenom.test(document.getElementById("vprenoma").value) == false) {
        alert("Le nom doit contenir uniquement des lettres.");
        document.getElementById("vprenoma").style.borderColor = "red";
        return false;
    }
    if (regexcin.test(document.getElementById("vcina").value) == false) {
        alert("Le CIN doit contenir exactement 8 chiffres.");
        document.getElementById("vcina").style.borderColor = "red";
        return false;
    }
    if (regxemail.test(document.getElementById("vemaila").value) == false) {
        alert("L'email doit être au format valide.");
        document.getElementById("vemail").style.borderColor = "red";
        return false;
    }
    if (regexassoc.test(document.getElementById("nom-assoc").value) == false) {
        alert("Nom de l'association doit contenir uniquement des lettres et des chiffres.");
        document.getElementById("nom-assoc").style.borderColor = "red";
        return false;
    }
    if (regexassoc.test(document.getElementById("adr-assoc").value) == false) {
        alert("L'adresse de l'association doit contenir uniquement des lettres et des chiffres.");
        document.getElementById("adr-assoc").style.borderColor = "red";
        return false;
    }
    if (regexidentifiant.test(document.getElementById("idf").value) == false) {
        alert("L'identifiant de l'association doit être au format valide : $ + 3 lettres majuscules + 2 chiffres.");
        document.getElementById("idf").style.borderColor = "red";
        return false;

    }
    if (regexpseudo.test(document.getElementById("pseudo-assoc").value) == false) {
        alert("Le pseudo doit contenir uniquement des lettres et au moins 3 caractères.");
        document.getElementById("pseudo-assoc").style.borderColor = "red";
        return false;
    }
    if (regexmdp.test(document.getElementById("pswd1-assoc").value) == false) {
        alert("Le mot de passe doit contenir au moins 8 caractères ou chiffres et se terminer par $ ou #.");
        document.getElementById("pswd1-assoc").style.borderColor = "red";
        return false;
    }
    if (document.getElementById("pswd1-assoc").value != document.getElementById("pswd2-assoc").value) {
        alert("Les mots de passe ne correspondent pas.");
        document.getElementById("pswd1-assoc").style.borderColor = "red";
        document.getElementById("pswd2-assoc").style.borderColor = "red";
        return false;
    }
    alert("Inscription réussie !");

}



function verifform_insc_donateur(){
    //if(document.getElementById("vnom").value==""){alert("veuillez entrer votre nom");return false;}
    if (regexnom_prenom.test(document.getElementById("vnom").value) == false) {
        alert("Le nom doit contenir uniquement des lettres.");
        document.getElementById("vnom").style.borderColor = "red";
        return false;
    }
    //if(document.getElementById("vprenom").value==""){alert("veuillez entrer votre prenom");return false;}
    if (regexnom_prenom.test(document.getElementById("vprenom").value) == false) {
        alert("Le prénom doit contenir uniquement des lettres.");
        document.getElementById("vprenom").style.borderColor = "red";
        return false;
    }
    if (regexcin.test(document.getElementById("vcin").value) == false) {
        alert("Le CIN doit contenir exactement 8 chiffres.");
        document.getElementById("vcin").style.borderColor = "red";
        return false;
    }
    if (regxemail.test(document.getElementById("vemail").value) == false) {
        alert("L'email doit être au format valide.");
        document.getElementById("vemail").style.borderColor = "red";
        return false;
    }
    if (regexpseudo.test(document.getElementById("pseudo-don").value) == false) {
        alert("Le pseudo doit contenir uniquement des lettres et au moins 3 caractères.");
        document.getElementById("pseudo-don").style.borderColor = "red";
        return false;
    }

    if (regexmdp.test(document.getElementById("pswd1-don").value) == false) {
        alert("Le mot de passe doit contenir au moins 8 caractères ou chiffres et se terminer par $ ou #.");
        return false;
    }

    if (document.getElementById("pswd1-don").value != document.getElementById("pswd2-don").value) {
        alert("Les mots de passe ne correspondent pas.");
        document.getElementById("pswd1-don").style.borderColor = "red";
        document.getElementById("pswd2-don").style.borderColor = "red";

        return false;
    }
    alert("Inscription réussie !");
}
function verifform_project(){
    if (regextitle.test(document.getElementById("title").value) == false) {
        alert("Le titre doit contenir uniquement des lettres.");
        document.getElementById("title").style.borderColor = "red";
        return false;
    } if (regextitle.test(document.getElementById("title").value) == true) {
        document.getElementById("title").style.borderColor = "green";

    }
    if (regexdesc.test(document.getElementById("description").value) == false) {
        alert("La description doit contenir uniquement des lettres et des chiffres.");
        document.getElementById("description").style.borderColor = "red";
        return false;
    }
    if (regexdesc.test(document.getElementById("description").value) == true) {
        document.getElementById("description").style.borderColor = "green";

    }
    if (regexmontant.test(document.getElementById("amount").value) == false) {
        alert("Le montant doit être un nombre valide.");
        document.getElementById("amount").style.borderColor = "red";
        return false;
    }
    if (regexmontant.test(document.getElementById("amount").value) == true) {
        document.getElementById("amount").style.borderColor = "green";
    }
    if (regexdate.test(document.getElementById("date").value) == false) {
        alert("La date doit être au format valide : AAAA-MM-JJ.");
        document.getElementById("date").style.borderColor = "red";
        return false;
    }
    if (regexdate.test(document.getElementById("date").value) == true) {
        document.getElementById("date").style.borderColor = "green";

    }
    alert("Projet créé avec succès !");

}
function check_account_assoc(){
    if(regexpseudo.test(document.getElementById("pseudo-assoc-log").value) == false){
        alert("Le pseudo incorrecte.");
        document.getElementById("pseudo-assoc-log").style.borderColor = "red";
        return false;
    }
    if(regexmdp.test(document.getElementById("pswd-assoc-log").value) == false){
        alert("Le format de mot de passe incorrecte.");
        document.getElementById("pswd-assoc-log").style.borderColor = "red";
        return false;
    }
    alert("Connexion réussie sdfghjklm!");
}

function check_account_donateur(){
    if(regexpseudo.test(document.getElementById("pseudo-donateur").value) == false){
        alert("Le pseudo incorrecte.");
        document.getElementById("pseudo-donateur").style.borderColor = "red";
    }
    if(regexmdp.test(document.getElementById("pswd1-donateur").value) == false){
        alert("Le format de mot de passe incorrecte.");
    }
    if(regexpseudo.test(document.getElementById("pseudo-donateur").value) == true && 
    regexmdp.test(document.getElementById("pswd1-donateur").value) == true){
        alert("Connexion réussie sdfghjklm!");
        return true;
    }
}

function verifform_project(){
    if (regextitle.test(document.getElementById("title").value) == false) {
        alert("Le titre doit contenir uniquement des lettres.");
        document.getElementById("title").style.borderColor = "red";
        return false;
    } if (regextitle.test(document.getElementById("title").value) == true) {
        document.getElementById("title").style.borderColor = "green";

    }
    if (regexdesc.test(document.getElementById("description").value) == false) {
        alert("La description doit contenir uniquement des lettres et des chiffres.");
        document.getElementById("description").style.borderColor = "red";
        return false;
    }
    if (regexdesc.test(document.getElementById("description").value) == true) {
        document.getElementById("description").style.borderColor = "green";

    }
    if (regexmontant.test(document.getElementById("amount").value) == false) {
        alert("Le montant doit être un nombre valide.");
        document.getElementById("amount").style.borderColor = "red";
        return false;
    }
    if (regexmontant.test(document.getElementById("amount").value) == true) {
        document.getElementById("amount").style.borderColor = "green";
    }
    if (regexdate.test(document.getElementById("date").value) == false) {
        alert("La date doit être au format valide : AAAA-MM-JJ.");
        document.getElementById("date").style.borderColor = "red";
        return false;
    }
    if (regexdate.test(document.getElementById("date").value) == true) {
        document.getElementById("date").style.borderColor = "green";

    }
    alert("Projet créé avec succès !");
    window.location.href='add_project.php';
}