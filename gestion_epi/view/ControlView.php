<?php

namespace view;
use model\Control;

/**
 * Displays the material control pages.
 */
class ControlView extends View
{
    /**
     * Displays the list of material controls.
     *
     * @param array $controls_list List of Control objects.
     */
    public function listAll(array $controls_list): void
    {
        $total = count($controls_list);
        $exceptional = 0;

        foreach ($controls_list as $control) {
            if ($control->getIsExceptional()) {
                $exceptional++;
            }
        }

        $periodic = $total - $exceptional;

        $this->getHeader();

        ?>

        <section class="control-page">

            <div class="page-heading">
                <div>
                    <h1>Contrôles périodiques</h1>

                    <p>
                        Consulter et gérer les contrôles
                        des équipements.
                    </p>
                </div>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <span>Total des contrôles</span>
                    <strong><?= $total ?></strong>
                </div>

                <div class="stat-card periodic-card">
                    <span>Contrôles périodiques</span>
                    <strong><?= $periodic ?></strong>
                </div>

                <div class="stat-card exceptional-card">
                    <span>Contrôles exceptionnels</span>
                    <strong><?= $exceptional ?></strong>
                </div>

            </div>

            <div class="control-toolbar">

                <a class="btn-primary"
                   href="?route=controls&action=add">

                    + Ajouter un contrôle

                </a>

            </div>

            <div class="table-container">

                <table class="control-table">

                    <thead>
                        <tr>
                            <th>Matériel</th>
                            <th>Contrôleur</th>
                            <th>Date du contrôle</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($controls_list)): ?>

                        <tr>
                            <td colspan="5" class="empty-state">
                                Aucun contrôle enregistré.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($controls_list as $control): ?>

                            <?php

                            $key = $control->getIdUser()
                                . '-'
                                . $control->getIdMaterial()
                                . '-'
                                . $control->getDate();

                            $is_exceptional =
                                $control->getIsExceptional();

                            ?>

                            <tr>

                                <td>
                                    #<?= $control->getIdMaterial() ?>
                                </td>

                                <td>
                                    #<?= $control->getIdUser() ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $control->getDate(),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>

                                    <span class="control-badge
                                        <?= $is_exceptional
                                            ? 'badge-exceptional'
                                            : 'badge-periodic' ?>">

                                        <?= $is_exceptional
                                            ? 'Exceptionnel'
                                            : 'Périodique' ?>

                                    </span>

                                </td>

                                <td class="table-actions">

                                    <a class="btn-action"
                                       href="?route=controls&amp;action=detail&amp;key=<?= rawurlencode($key) ?>">

                                        Voir

                                    </a>

                                    <a class="btn-action"
                                       href="?route=controls&amp;action=update&amp;key=<?= rawurlencode($key) ?>">

                                        Modifier

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <?php

        $this->getFooter();
    }


/**
 * Displays the details of one control.
 *
 * @param Control $control The selected control.
 */
public function listOne(Control $control): void
{
    $key = $control->getIdUser()
        . '-'
        . $control->getIdMaterial()
        . '-'
        . $control->getDate();

    $is_exceptional = $control->getIsExceptional();

    $this->getHeader();

    ?>

    <section class="control-page">

        <a class="back-link"
           href="?route=controls">

            &larr; Retour aux contrôles

        </a>

        <div class="detail-heading">

            <div class="page-heading">

                <h1>Détails du contrôle</h1>

                <p>
                    Informations et rapport du contrôle.
                </p>

            </div>

            <a class="btn-primary"
               href="?route=controls&amp;action=update&amp;key=<?= rawurlencode($key) ?>">

                Modifier

            </a>

        </div>

        <div class="detail-card">

            <h2>Informations générales</h2>

            <div class="detail-grid">

                <div class="detail-field">

                    <span>Identifiant du matériel</span>

                    <strong>
                        #<?= $control->getIdMaterial() ?>
                    </strong>

                </div>

                <div class="detail-field">

                    <span>Identifiant du contrôleur</span>

                    <strong>
                        #<?= $control->getIdUser() ?>
                    </strong>

                </div>

                <div class="detail-field">

                    <span>Date du contrôle</span>

                    <strong>
                        <?= htmlspecialchars(
                            $control->getDate(),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>

                </div>

                <div class="detail-field">

                    <span>Type de contrôle</span>

                    <div>

                        <span class="control-badge
                            <?= $is_exceptional
                                ? 'badge-exceptional'
                                : 'badge-periodic' ?>">

                            <?= $is_exceptional
                                ? 'Exceptionnel'
                                : 'Périodique' ?>

                        </span>

                    </div>

                </div>

            </div>

        </div>

        <div class="detail-card">

            <h2>Rapport du contrôle</h2>

            <div class="report-content"><?= htmlspecialchars(
                $control->getReport(),
                ENT_QUOTES,
                'UTF-8'
            ) ?></div>

        </div>

    </section>

    <?php

    $this->getFooter();
}


/**
 * Displays the control creation form.
 *
 * @param array $data Form values.
 * @param string $error Error message.
 * @param string $csrf_token CSRF protection token.
 */
public function addForm(
    array $data,
    string $error,
    string $csrf_token
): void
{
    $id_user = $data['id_user'] ?? '';
    $id_material = $data['id_material'] ?? '';
    $date = $data['date'] ?? date('Y-m-d');
    $report = $data['report'] ?? '';
    $is_exceptional =
        $data['is_exceptional'] ?? '0';

    $this->getHeader();

    ?>

    <section class="control-page">

        <a class="back-link"
           href="?route=controls">

            &larr; Retour aux contrôles

        </a>

        <div class="page-heading">

            <h1>Ajouter un contrôle</h1>

            <p>
                Enregistrer un nouveau contrôle
                d'équipement.
            </p>

        </div>

        <?php if ($error !== ''): ?>

            <div class="form-error" role="alert">

                <?= htmlspecialchars(
                    $error,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

        <?php endif; ?>

        <form class="control-form"
              method="POST"
              action="?route=controls&amp;action=add">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars(
                       $csrf_token,
                       ENT_QUOTES,
                       'UTF-8'
                   ) ?>">

            <h2>Informations générales</h2>

            <div class="form-grid">

                <div class="form-group">

                    <label for="id_material">
                        Identifiant du matériel *
                    </label>

                    <input type="number"
                           id="id_material"
                           name="id_material"
                           min="1"
                           max="2147483647"
                           required
                           value="<?= htmlspecialchars(
                               $id_material,
                               ENT_QUOTES,
                               'UTF-8'
                           ) ?>">

                </div>

                <div class="form-group">

                    <label for="id_user">
                        Identifiant du contrôleur *
                    </label>

                    <input type="number"
                           id="id_user"
                           name="id_user"
                           min="1"
                           max="2147483647"
                           required
                           value="<?= htmlspecialchars(
                               $id_user,
                               ENT_QUOTES,
                               'UTF-8'
                           ) ?>">

                </div>

                <div class="form-group">

                    <label for="date">
                        Date du contrôle *
                    </label>

                    <input type="date"
                           id="date"
                           name="date"
                           min="1000-01-01"
                           max="9999-12-31"
                           required
                           value="<?= htmlspecialchars(
                               $date,
                               ENT_QUOTES,
                               'UTF-8'
                           ) ?>">

                </div>

                <div class="form-group">

                    <label for="is_exceptional">
                        Type de contrôle *
                    </label>

                    <select id="is_exceptional"
                            name="is_exceptional"
                            required>

                        <option value="0"
                            <?= $is_exceptional === '0'
                                ? 'selected'
                                : '' ?>>

                            Périodique

                        </option>

                        <option value="1"
                            <?= $is_exceptional === '1'
                                ? 'selected'
                                : '' ?>>

                            Exceptionnel

                        </option>

                    </select>

                </div>

            </div>

            <div class="form-group report-group">

                <label for="report">
                    Rapport du contrôle *
                </label>

                <textarea id="report"
                          name="report"
                          rows="8"
                          required
                          placeholder="Saisir les observations du contrôle..."><?= htmlspecialchars(
                              $report,
                              ENT_QUOTES,
                              'UTF-8'
                          ) ?></textarea>

            </div>

            <p class="form-help">
                * Champs obligatoires
            </p>

            <div class="form-actions">

                <a class="btn-secondary"
                   href="?route=controls">

                    Annuler

                </a>

                <button type="submit"
                        class="btn-primary">

                    Enregistrer le contrôle

                </button>

            </div>

        </form>

    </section>

    <?php

    $this->getFooter();
}


}
