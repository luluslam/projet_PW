<?php
// src/Controller/FormController.php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class FormController
{
    #[Route('/tuteur/nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
        $html = <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
            <head><meta charset="UTF-8"><title>Nouveau tuteur</title></head>
                <body>
                    <h1>Inscription d'un tuteur</h1>
                    <form action="/tuteur/enregistrer" method="post">
                    <label>Nom : <input type="text" name="nom"></label><br>
                    <label>Prénom : <input type="text" name="prenom"></label><br>
                    <label>Email : <input type="email" name="email"></label><br>
                    
                    <input type="radio" name="civilite" value="M" id="civ-m">
                    <label for="civ-m">M.</label>
                    <input type="radio" name="civilite" value="Mme" id="civ-mme">
                    <label for="civ-mme">Mme</label>

                    <br>

                    <select name="secteur">
                        <option value="banque">Banque</option>
                        <option value="sante">Santé</option>
                        <option value="administration">Administration</option>
                    </select>

                    <br>

                    <input type="checkbox" name="competences[]" value="web">
                    <label for="competences"> web </label>
                    <input type="checkbox" name="competences[]" value="java">
                    <label for="competences"> java </label>
                    <input type="checkbox" name="competences[]" value="cyber">
                    <label for="competences"> cyber </label>

                    <br>

                    <select name="langues[]" multiple size="5">
                    <option value="fr">Français</option>
                    <option value="en">Anglais</option>
                    </select>

                    <br>

                    <input type="number" name="stagiaires" min="1" max="5">
                    <label for="stagiaires">Nombre de stagiaires</label>
                    
                    <br>

                    <input type="date" name="date">
                    <label for="date">Disponible à partir du</label>

                    <br>

                    <textarea name="commentaire"></textarea>
                    <label for="commentaire">Commentaire</label>

                    <br>

                     <button type="submit">Enregistrer</button>
                    </form>
                </body>
        </html>
        HTML;
        return new Response($html);
    }

    #[Route('/tuteur/enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        $nom = $request->request->get('nom', '');
        $prenom = $request->request->get('prenom', '');
        $email = $request->request->get('email', '');
        $civilite = $request->request->get('civilite', '');
        $competences = $request->request->all('competences');  // On récupère un tableau donc request->all()
        $langues = $request->request->all('langues');
        $stagiaires = $request->request->get('stagiaires', '');
        $date = $request->request->get('date', '');
        $commentaire = $request->request->get('commentaire', '');

        foreach ($competences as $competence) {
            "<ul><li>" . $competence . "</li></ul>";
        }

        var_dump($nom, $prenom, $email, $civilite, $competences, $langues, $stagiaires, $date, $commentaire); // Affiche les données dans le terminal pour vérification

        $erreurs = [];
        if(!trim($nom)) {
            $erreurs[] = 'Le nom est obligatoire';
        }

        if(!trim($prenom)) {
            $erreurs[] = 'Le prénom est obligatoire';
        }

        if(filter_var($email, FILTER_VALIDATE_EMAIL) == false){
            $erreurs[] = "L'email est invalide";
        }

        if(!isset($civilite)){
            $erreurs[] = 'La civilité est obligatoire';
        }

        if(!isset($secteur)){
            $erreurs[] = 'Le secteur est obligatoire';
        }

        if(!isset($competences)){
            $erreurs[] = 'Au moins une compétence est obligatoire';
        }

        if($stagiaires < 1 || $stagiaires > 5){
            $erreurs[] = 'Le nombre de stagiaires doit être compris entre 1 et 5';
        }

        return new Response('<html><body>Le tuteur ' . htmlspecialchars($prenom) . ' ' .
            htmlspecialchars($nom) . ' (' . htmlspecialchars($email) . ') a bien
        été enregistré.</body></html>');

        return new Response('<pre>' . print_r($request->request->all(), true) . '</pre>');

    }
}