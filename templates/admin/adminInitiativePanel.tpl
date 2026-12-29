<!-- Font Awesome Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" crossorigin="" href="%1$sassets/styles/initiative.css?v=%2$s">
<link rel="stylesheet" crossorigin="" href="%1$sassets/styles/draft.css?v=%2$s">
    <!--
    -->
%3$s
<div class="initiative-menu initiative-tracker-menu hidden">
    <div class="menu-group">
        <button type="button" class="menu-parent" aria-expanded="false">
            Outils
            <i aria-hidden="true" class="fa-solid fa-chevron-right"></i>
        </button>
        <div class="menu-children">
            <button type="button" data-rank="child"
                    data-bs-toggle="modal" data-bs-target="#diceRollerModal">
                <i class="fa-solid fa-cube" aria-hidden="true"></i>
                Dice Roller
            </button>
        </div>
    </div>
    <div class="menu-group">
        <button type="button" class="menu-parent" aria-expanded="false">
            Campagne
            <i aria-hidden="true" class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
<!--
    <button title="Expand or collapse this section" class="flex w-full items-center justify-between border-t border-gray-700 px-4 pt-2.5 pb-1 text-left text-[10px] font-bold tracking-wider text-gray-500 uppercase transition hover:text-gray-300 svelte-x1i5gj">
        Campaign <i aria-hidden="true" class="fa-solid fa-chevron-down shrink-0 text-xs transition-transform -rotate-90 svelte-x1i5gj"></i>
    </button>
    <button title="Expand or collapse this section" class="flex w-full items-center justify-between border-t border-gray-700 px-4 pt-2.5 pb-1 text-left text-[10px] font-bold tracking-wider text-gray-500 uppercase transition hover:text-gray-300 svelte-x1i5gj">
        Account <i aria-hidden="true" class="fa-solid fa-chevron-down shrink-0 text-xs transition-transform -rotate-90 svelte-x1i5gj"></i>
    </button>
    <button title="Expand or collapse this section" class="flex w-full items-center justify-between border-t border-gray-700 px-4 pt-2.5 pb-1 text-left text-[10px] font-bold tracking-wider text-gray-500 uppercase transition hover:text-gray-300 svelte-x1i5gj">
        Display <i aria-hidden="true" class="fa-solid fa-chevron-down shrink-0 text-xs transition-transform -rotate-90 svelte-x1i5gj"></i>
    </button>
-->
    <a href="https://dd5.jhugues.fr/wp-admin/admin.php?page=hj-dd5/admin_manage.php" rel="noopener noreferrer" title="Retour à l'admin">Retour à l'admin</a>
</div>

<div class="initiative-body">
    <aside class="party" aria-label="">%4$s</aside>
    <main class="initiative-main">
        <div class="active-combatants %6$s">
            <div class="panel-header %9$s">%7$s</div>

            <div class="initiative-main-content">
                %8$s
                <p>Ajouter personnages et ennemis, puis entrer les jets d'initiative pour commencer.</p>

                <div role="dialog" aria-modal="true" aria-label="Edit max HP"
                    class="d-none overlay" tabindex="-1" data-target="edit-maxHp-monster">
                    <div class="edit-maxHp-monster">
                        <div class="panel-header">
                            <div>
                                <h3 title="Max HP — Maximum Hit Points" data-abbr-auto="">Edit Max HP</h3>
                                <p>Zombie 1</p>
                            </div>
                            <button aria-label="Close" class="close-button">
                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="panel-body">
                            <label for="edit-max-hp" title="Maximum de Points de Vie" data-abbr-auto="">PV max</label>
                            <input id="edit-max-hp" type="number" min="1" class="input-field">
                        </div>
                        <div class="panel-footer">
                            <button class="confirm-button">Save</button>
                        </div>
                    </div>
                </div>

                <div role="presentation" class="d-none overlay" data-target="edit-conditions">
                    <div class="edit-condition">
                        <div class="edit-condition-header">
                            <i class="fa-solid fa-stopwatch" aria-hidden="true"></i>
                            <span class="edit-condition-header-title">Ajouter un Etat</span>
                        </div>
                        <div class="edit-condition-body">
                            <p class="edit-condition-description">Ajouter <span class="condition-name" id="condition-label">Grappled</span> à <span class="target-name" title="Animated Armor 1" data-clip-auto="" id="target-label">Animated Armor 1</span></p>
                            <p class="edit-condition-help">Combien de temps cet état doit-il durer ?</p>
                            <div class="duration-container">
                                <label for="condition-rounds-input" class="duration-label">Rounds</label>
                                <input id="condition-rounds-input" type="number" min="1" max="99" class="condition-rounds-input">
                            </div>
                        </div>
                        <div class="edit-condition-footer">
                            <button id="condition-submit" class="condition-btn-add">Ajouter (<span id="condition-duration">1 round</span>)</button>
                            <button id="condition-no-limit" class="condition-btn-unlimited">Aucune limite</button>
                            <button aria-label="Annuler" class="close-condition-modal">
                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div role="dialog" aria-modal="true" aria-label="Fiche de monstre" class="panel-show-monster overlay d-none" tabindex="-1">
        </div>

        <div id="diceRollerModal" role="dialog" aria-modal="true" aria-label="Dice roller" class="d-none panel-show-rolls overlay" tabindex="-1">
            <div class="panel">
                <div class="panel-header">
                    <h3>
                        <i class="fa-solid fa-dice" aria-hidden="true"></i> Dice Roller
                    </h3>
                    <button aria-label="Close"><i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i></button>
                </div>
                <div class="panel-body px-5 py-4">
                    <p class="title-section">Type de dé</p>
                    <div class="dice-list">
                        <button class="de">d4</button>
                        <button class="de">d6</button>
                        <button class="de">d8</button>
                        <button class="de">d10</button>
                        <button class="de">d12</button>
                        <button class="de active">d20</button>
                        <button class="de">d100</button>
                    </div>
                    <div class="qte-mod-block">
                        <div class="block-quantity">
                            <p class="title-section">Quantité</p>
                            <div class="qte-mod-content">
                                <button aria-label="Diminuer la quantité">
                                    <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                </button>
                                <input aria-label="Nombre de dés" type="number" min="1" max="99">
                                <button aria-label="Augmenter la quantité">
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="block-modifier">
                            <p class="title-section">Modificateur</p>
                            <div class="qte-mod-content">
                                <button aria-label="Diminuer le modificateur">
                                    <i class="fa-solid fa-minus" aria-hidden="true"></i>
                                </button>
                                <input aria-label="Modificateur" type="number" min="-99" max="99">
                                <button aria-label="Augmenter le modificateur">
                                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="saisie-inline">
                        <span>1d20</span>
                        <button>Lancer</button>
                    </div>
                    <div class="interface-resultat">
                        <div class="dice-result">
                            <div title="Die 1" class="de de-min">15</div>
                            <div title="Die 1" class="de">15</div>
                            <div title="Die 1" class="de de-max">15</div>
                        </div>
                        <p class="label">Total : <span class="text-amber-300">15</span></p>
                        <button>Lancer à nouveau</button>
                    </div>
                    <div class="historic-list">
                        <p class="title-section">Lancers récents</p>
                        <div class="flex flex-col gap-1">
                            <div class="historic-item">
                                <span class="label">2d6+2</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="resultat">[4, 6]</span>
                                    <span class="total">12</span>
                                </div>
                            </div>
                            <div class="historic-item">
                                <span class="label">1d20</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="resultat">[15]</span>
                                    <span class="total">15</span>
                                </div>
                            </div>
                            <div class="historic-item">
                                <span class="label">1d20</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="resultat">[15]</span>
                                    <span class="total">15</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <aside class="ennemies" aria-label="">%5$s</aside>
</div>

<div class="toast-container top-0 end-0">%10$s</div>

<!-- Bootstrap -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"
    integrity="sha512-nKXmKvJyiGQy343jatQlzDprflyB5c+tKCzGP3Uq67v+lmzfnZUi/ZT+fc6ITZfSC5HhaBKUIvr/nTLCV+7F+Q=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"
    integrity="sha512-57oZ/vW8ANMjR/KQ6Be9v/+/h6bq9/l3f0Oc7vn6qMqyhvPd1cvKBRWWpzu0QoneImqr2SkmO4MSqU+RpHom3Q=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script type="module" src="%1$sassets/js/initiative/init-main.js?v=%2$s"></script>
<!--
<script src="%1$sassets/js/initiative.js?v=%2$s"></script>
<script src="%1$sassets/js/combat.js?v=%2$s"></script>
<script src="%1$sassets/js/draft.js?v=%2$s"></script>
-->
