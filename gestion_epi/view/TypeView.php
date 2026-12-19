<?php
namespace view;
use model\Type;

/**
 * Classe fournissant les vues pour la gestion des types de matériel
 *
 * Page unique "Types de matériel" : tableau des types à gauche et panneau
 * (nouveau type / modification) à droite, comme dans les maquettes de l'équipe.
 * Page de confirmation pour la suppression.
 *
 * @brief Vues web de gestion des types
 * @author Samson HOUNDEGLA
 * @version 20261218
 */
class TypeView extends View {
    
    /**
     * Affichage vue principale de gestion des types
     * Affiche la liste et le panneau de saisie
     * @param array $list liste des types
     * @param Type|null $edit type à modifier (null : le panneau propose la création d'un type)
     */
    public function listAll(array $list, ?Type $edit = null) {
        $this->getHeader();
        $count = count($list);
        
        echo '<div class="page-layout">';
        echo '<div class="page-main">';
        echo '<h1>Types de matériel</h1>';
        echo '<p class="subtitle">Gérez la liste des types de matériel de spéléologie (mousqueton, corde, casque...). Ajoutez, modifiez ou supprimez un type.</p>';
        echo '<p><a class="btn btn-primary" href="?route=types&action=add#name">' . $this->icon('plus', 18) . 'Ajouter un type</a></p>';
        
        echo '<div class="search"><label for="search" class="sr-only" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Rechercher un type</label>';
        echo $this->icon('search', 18);
        echo '<input type="search" id="search" placeholder="Rechercher un type..." /></div>';
        
        echo '<div class="table-card"><div class="table-scroll">';
        echo '<table id="types-table"><thead><tr><th scope="col">Numéro</th><th scope="col">Nom du type</th><th scope="col">Actions</th></tr></thead><tbody>';
        foreach ($list as $type)
        {
            $name = $this->escape($type->getName());
            $selected = ($edit !== null && $edit->getId() == $type->getId()) ? ' class="selected"' : '';
            echo '<tr' . $selected . '>';
            echo '<td>' . (int) $type->getId() . '</td>';
            echo '<td class="type-name">' . $name . '</td>';
            echo '<td class="actions">';
            echo '<a class="icon-btn" title="Modifier" aria-label="Modifier ' . $name . '" href="?route=types&action=update&id=' . (int) $type->getId() . '">' . $this->icon('pen', 16) . '</a>';
            echo '<a class="icon-btn" title="Supprimer" aria-label="Supprimer ' . $name . '" href="?route=types&action=delete&id=' . (int) $type->getId() . '">' . $this->icon('bin', 16) . '</a>';
            echo '</td>';
            echo "</tr>\n";
        }
        echo '</tbody></table></div>';
        if ($count > 0) {
            echo '<div class="table-foot">Affichage de 1 à ' . $count . ' sur ' . $count . ' type' . ($count > 1 ? 's' : '') . '</div>';
        } else {
            echo '<div class="table-foot">Aucun type enregistré</div>';
        }
        echo '</div>';
        echo '</div>';
        
        $this->panel($edit);
        echo '</div>';
        
        echo '<script>
        document.getElementById("search").addEventListener("input", function () {
            var q = this.value.toLowerCase();
            var rows = document.querySelectorAll("#types-table tbody tr");
            for (var i = 0; i < rows.length; i++) {
                var n = rows[i].querySelector(".type-name").textContent.toLowerCase();
                rows[i].style.display = (n.indexOf(q) === -1) ? "none" : "";
            }
        });
        </script>';
        
        $this->getFooter();
    }
    
    
    /**
     * Affichage de la page de confirmation de suppression d'un type
     * @param Type $t le type à supprimer
     */
    public function deleteForm(Type $t) {
        $this->getHeader();
        
        echo '<div class="page-layout"><div class="panel">';
        echo '<h2>Supprimer le type</h2>';
        echo '<p class="hint">Voulez-vous vraiment supprimer le type « ' . $this->escape($t->getName()) . ' » (n° ' . (int) $t->getId() . ') ?<br />Un type encore utilisé par un modèle ne peut pas être supprimé.</p>';
        echo '<form method="post" action="?route=types&action=delete">';
        echo '<input type="hidden" name="id" value="' . (int) $t->getId() . '" />';
        echo '<div class="buttons">';
        echo '<a class="btn btn-secondary" href="?route=types">Annuler</a>';
        echo '<button type="submit" class="btn btn-danger">Supprimer</button>';
        echo '</div>';
        echo "</form>\n";
        echo '</div></div>';
        
        $this->getFooter();
    }
    
    
    /**
     * Panneau de droite : formulaire de création ou de modification
     * @param Type|null $t type à modifier, null pour une création
     */
    private function panel(?Type $t) {
        echo '<aside class="panel">';
        if ($t === null) {
            echo '<h2>Nouveau type</h2><p class="hint">Saisissez les informations du type.</p>';
            echo '<form method="post" action="?route=types&action=add">';
            echo '<div class="field"><label for="name">Nom du type</label>';
            echo '<input type="text" name="name" id="name" placeholder="Mousqueton, corde..." required="required" /></div>';
        } else {
            echo '<h2>Modifier le type</h2><p class="hint">Modifiez le nom du type. Le numéro ne peut pas être changé.</p>';
            echo '<form method="post" action="?route=types&action=update">';
            echo '<div class="field"><label for="id">Numéro</label>';
            echo '<input type="text" value="' . (int) $t->getId() . '" name="id" id="id" readonly="readonly" /></div>';
            echo '<div class="field"><label for="name">Nom du type</label>';
            echo '<input type="text" value="' . $this->escape($t->getName()) . '" name="name" id="name" required="required" /></div>';
        }
        echo '<div class="buttons">';
        echo '<a class="btn btn-secondary" href="?route=types">Annuler</a>';
        echo '<button type="submit" class="btn btn-primary">Enregistrer</button>';
        echo '</div>';
        echo "</form>\n";
        echo '</aside>';
    }
    
    
    /**
     * Retourne une icône SVG
     * @param string $name plus, search, pen ou bin
     * @param int $size taille en pixels
     * @return string
     */
    private function icon(string $name, int $size) {
        $paths = array(
            'plus'   => '<path d="M12 5v14M5 12h14"/>',
            'search' => '<circle cx="11" cy="11" r="6"/><path d="M16 16l4 4"/>',
            'pen'    => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
            'bin'    => '<path d="M5 7h14M9 7V4h6v3M7 7l1 13h8l1-13"/>'
        );
        return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
    }
    
    
    /**
     * Protège une valeur avant affichage dans la page HTML
     * @param mixed $value
     * @return string
     */
    private function escape($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
