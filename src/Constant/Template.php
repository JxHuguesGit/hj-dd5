<?php

namespace src\Constant;

final class Template
{
    public const ASSETS_PATH         = 'assets/';
    public const HTML_PATH           = self::ASSETS_PATH . 'html/';
    public const LOGS_PATH           = self::ASSETS_PATH . 'logs/';

    public const SRC_PATH            = 'src/';

    public const TEMPLATE_PATH       = 'templates/';

    public const BASE                = self::TEMPLATE_PATH . 'base.tpl';
    public const BASE_AOE            = self::TEMPLATE_PATH . 'baseAoe.tpl';
    public const BASE_MAP            = self::TEMPLATE_PATH . 'baseMap.tpl';
    public const BASE_GLOSSAIRE      = self::TEMPLATE_PATH . 'baseGlossaire.tpl';
    public const BASE_INITIATIVE     = self::TEMPLATE_PATH . 'baseInitiative.tpl';
    public const FOOTER              = self::TEMPLATE_PATH . 'footer.tpl';
    public const HEADER              = self::TEMPLATE_PATH . 'header.tpl';
    public const LOCAL_CSS           = self::TEMPLATE_PATH . 'localCss.tpl';
    public const LOCAL_JS            = self::TEMPLATE_PATH . 'localJs.tpl';
    public const WWW_CSS             = self::TEMPLATE_PATH . 'wwwCss.tpl';
    public const WWW_JS              = self::TEMPLATE_PATH . 'wwwJs.tpl';

    public const ADMIN_PATH          = self::TEMPLATE_PATH . 'admin/';
    public const ADMINBASE           = self::ADMIN_PATH . 'adminBase.tpl';
    public const ADMINSIDEBAR        = self::ADMIN_PATH . 'adminSidebar.tpl';
    public const ADMINSIDEBARITEM    = self::ADMIN_PATH . 'adminSidebarItem.tpl';
    public const ADMINNAV            = self::ADMIN_PATH . 'adminNav.tpl';
    public const ADMININITIATIVEPANEL = self::ADMIN_PATH . 'adminInitiativePanel.tpl';
    public const ADMINCOMBATPARTICIPANT = self::ADMIN_PATH . 'adminCombatParticipant.tpl';
    public const ADMININITCBTBUTTON = 'adminInitiativeCombatButton.tpl';

    public const ADMINCHARACTER      = self::ADMIN_PATH . 'adminCharacter.tpl';
    public const ADMINQUICKINFO      = self::ADMIN_PATH . 'adminCharacterQuickInfo.tpl';
    public const ADMINCHARABILITY    = self::ADMIN_PATH . 'adminCharacterAbility.tpl';
    public const ADMINCHARPROFBONUS  = self::ADMIN_PATH . 'adminCharacterQuickInfoProfBonus.tpl';
    public const ADMINCHARSPEED      = self::ADMIN_PATH . 'adminCharacterQuickInfoSpeed.tpl';
    public const ADMINCHARHEROICINS  = self::ADMIN_PATH . 'adminCharacterQuickInfoHeroicInspiration.tpl';
    public const ADMINCHARSUBSECTION = self::ADMIN_PATH . 'adminCharacterSubsections.tpl';
    public const ADMINCHARSUBSECABIL = self::ADMIN_PATH . 'adminCharacterSubsectionAbilities.tpl';
    public const ADMINCHARSUBSECABY  = self::ADMIN_PATH . 'adminCharacterSubsectionAbility.tpl';
    public const ADMINCHARSUBSECCBT  = self::ADMIN_PATH . 'adminCharacterSubsectionCombat.tpl';
    public const ADMINCHARSUBSECSKLS = self::ADMIN_PATH . 'adminCharacterSubsectionSkills.tpl';
    public const ADMINCHARSUBSECSKL  = self::ADMIN_PATH . 'adminCharacterSubsectionSkill.tpl';
    public const ADMINCHARSUBSECPSV  = self::ADMIN_PATH . 'adminCharacterSubsectionPassive.tpl';
    public const ADMINCHARSUBSECMLG  = self::ADMIN_PATH . 'adminCharacterSubsectionMaterielLangue.tpl';

    public const ADMINCOMPENDIUM     = self::ADMIN_PATH . 'adminCompendium.tpl';

    public const ADMINTIMELINE       = self::ADMIN_PATH . 'adminTimeline.tpl';
    public const ADMINWIP            = self::ADMIN_PATH . 'adminWip.tpl';

    public const ADMINMAPTOKTABLE    = self::ADMIN_PATH . 'adminMapTokenTable.tpl';
    public const ADMINTOKENTABLE     = self::ADMIN_PATH . 'adminTokenTable.tpl';
    public const ADDMAPTOKMODAL      = self::TEMPLATE_PATH . 'modal/addMapToken.tpl';
    public const ADDTOKENMODAL       = self::TEMPLATE_PATH . 'modal/addToken.tpl';
    public const TURNCONTROLS        = self::ADMIN_PATH . 'turnControls.tpl';

    public const CARD_PATH           = self::TEMPLATE_PATH . 'card/';
    public const ARMOR_CARD          = self::CARD_PATH . 'armorCard.tpl';
    public const TOOL_CARD           = self::CARD_PATH . 'toolCard.tpl';
    public const GEAR_CARD           = self::CARD_PATH . 'gearCard.tpl';
    public const FEAT_CARD           = self::CARD_PATH . 'featCard.tpl';
    public const MAP_CARD            = self::CARD_PATH . 'mapCard.tpl';
    public const MONSTER_CARD        = self::CARD_PATH . 'monsterCard.tpl';
    public const NOT_FOUND_CARD      = self::CARD_PATH . 'notFoundCard.tpl';
    public const SPELL_CARD          = self::CARD_PATH . 'spellCard.tpl';
    public const SPELL_DETAIL_CARD   = self::CARD_PATH . 'spellDetailCard.tpl';
    public const FEAT_DETAIL_CARD    = self::CARD_PATH . 'featDetailCard.tpl';
    public const ORIGIN_CARD         = self::CARD_PATH . 'origineCard.tpl';
    public const ORIGIN_DETAIL_CARD  = self::CARD_PATH . 'origineDetailCard.tpl';
    public const SKILL_DETAIL_CARD   = self::CARD_PATH . 'skillDetailCard.tpl';
    public const SPECIE_DETAIL_CARD  = self::CARD_PATH . 'specieDetailCard.tpl';
    public const SPECIES_POWER_CARD  = self::CARD_PATH . 'speciesPowerCard.tpl';
    public const WEAPON_CARD         = self::CARD_PATH . 'weaponCard.tpl';

    public const CASTE_PATH          = self::TEMPLATE_PATH . 'caste/';
    public const CASTE_DETAIL_GEN    = self::CASTE_PATH . 'casteDetailGenerique.tpl';
    public const CASTE_DETAIL_CLE    = self::CASTE_PATH . 'casteDetailCLE.tpl';
    public const CASTE_DETAIL_FIG    = self::CASTE_PATH . 'casteDetailFIG.tpl';
    public const CASTE_DETAIL_ROG    = self::CASTE_PATH . 'casteDetailROG.tpl';
    public const CASTE_DETAIL_WIZ    = self::CASTE_PATH . 'casteDetailWIZ.tpl';

    public const FORM_PATH           = self::TEMPLATE_PATH . 'form/';
    public const FORM_CARD           = self::FORM_PATH . 'formCard.tpl';
    public const FILTER_MONSTER      = self::FORM_PATH . 'monsterFilter.tpl';
    public const FILTER_SPELL        = self::FORM_PATH . 'spellFilter.tpl';
    public const FORM_MONSTERABILITY = self::FORM_PATH . 'RpgMonster.tpl';
    public const FORM_MAP_EDIT       = self::FORM_PATH . 'formMap.tpl';

    public const HERO_PATH           = self::TEMPLATE_PATH . 'hero/';
    public const HERO_CREATE_HEADER  = self::HERO_PATH . 'createHeader.tpl';
    public const HERO_CREATE_FORM    = self::HERO_PATH . 'createForm.tpl';

    public const PUBLIC_PATH         = self::TEMPLATE_PATH . 'public/';
    public const MAIN_PAGE           = self::PUBLIC_PATH . 'main.tpl';
    public const HOME_PAGE           = self::PUBLIC_PATH . 'home.tpl';
    public const DETAIL_PAGE         = self::PUBLIC_PATH . 'detail.tpl';
    public const CATEGORY_PAGE       = self::PUBLIC_PATH . 'category.tpl';
    public const GRID_PAGE           = self::PUBLIC_PATH . 'grid.tpl';

    public const WIP_PAGE            = self::PUBLIC_PATH . 'wip.tpl';
    public const NOT_FOUND           = self::PUBLIC_PATH . 'wip.tpl';

    public const UTILITIES_PATH      = self::TEMPLATE_PATH . 'utilities/';
    public const CASTE_SELECT_BTN    = self::UTILITIES_PATH . 'casteSelectionButton.tpl';
    public const HERO_SELECTION_LINE = self::UTILITIES_PATH . 'heroSelectionLine.tpl';

    public const CREATE_PATH         = self::TEMPLATE_PATH . 'creation/';
    public const CREATE_CLASSE       = self::CREATE_PATH . 'step-classe.tpl';
    public const CREATE_NAME         = self::CREATE_PATH . 'step-name.tpl';
    public const CREATE_ORIGIN       = self::CREATE_PATH . 'step-origin.tpl';
    public const CREATE_SPECIES      = self::CREATE_PATH . 'step-species.tpl';
    public const CREATE_FEAT         = self::CREATE_PATH . 'step-feat.tpl';
    public const CREATE_SKILLTOOL    = self::CREATE_PATH . 'step-skillTool.tpl';
    public const CREATE_SIDEBAR      = self::CREATE_PATH . 'step-sidebar.tpl';

    public const MODAL_PATH          = self::TEMPLATE_PATH . 'modal/';
    public const MAIN_MODAL          = self::MODAL_PATH . 'modal.tpl';
    public const MAIN_TOAST          = self::MODAL_PATH . 'toast.tpl';
    public const SPELL_FILTER_MODAL  = self::MODAL_PATH . 'spellFilter.tpl';
    public const MONSTER_FILTER_MODAL = self::MODAL_PATH . 'monsterFilter.tpl';
    public const MODAL_MONSTER        = self::MODAL_PATH . 'modalMonster/modalMonster.tpl';
    public const MODAL_MONSTER_OVERVIEW = self::MODAL_PATH . 'modalMonster/monsterOverview.tpl';
    public const MODAL_MONSTER_SCORES   = self::MODAL_PATH . 'modalMonster/modalScores.tpl';
    public const MODAL_MONSTER_ABILITY = self::MODAL_PATH . 'modalMonster/modalAbility.tpl';

    public const MAP_PAGE_PJ          = self::PUBLIC_PATH . 'map-pj.tpl';
    public const MAP_PAGE_MJ          = self::PUBLIC_PATH . 'map-mj.tpl';
    public const AOE_PAGE             = self::PUBLIC_PATH . 'aoe.tpl';
    public const GLOSSAIRE_PAGE       = self::PUBLIC_PATH . 'glossaire.tpl';
    public const INITIATIVE_PAGE      = self::PUBLIC_PATH . 'initiative.tpl';

    public const IT_PATH                = self::TEMPLATE_PATH . 'initiativeTracker/';
    public const ADMIN_IT_HEADER        = self::IT_PATH . 'ITAdminHeader.tpl';
    public const ADMIN_IT_PARTY_ASIDE   = self::IT_PATH . 'ITAdminAsideParty.tpl';
    public const ADMIN_IT_ENNEMY_ASIDE  = self::IT_PATH . 'ITAdminAsideEnnemies.tpl';
    public const ADMIN_IT_PARTY_MEMBER  = self::IT_PATH . 'ITAdminAsidePartyMember.tpl';
    public const ADMIN_IT_ENNEMY_MEMBER = self::IT_PATH . 'ITAdminAsideEnnemy.tpl';
    public const ADMIN_IT_HEADER_PANEL  = self::IT_PATH . 'ITAdminMainHeaderPanel.tpl';
    public const ADMIN_IT_CONTENT_PANEL = self::IT_PATH . 'ITAdminMainCombatantPanel.tpl';
    public const ADMIN_IT_CBT_STATUS    = self::IT_PATH . 'ITAdminCombatantStatus.tpl';
    public const PUBLIC_PLAYER_VIEW     = self::IT_PATH . 'ITPlayerView.tpl';
    public const PUBLIC_JOIN_LOGIN      = self::IT_PATH . 'ITPlayerViewJoinLogin.tpl';
    public const PUBLIC_FRONT_ITCHAR    = self::IT_PATH . 'ITPlayerViewFrontCharacter.tpl';
    public const PUBLIC_QUEUED_ITCHAR   = self::IT_PATH . 'ITPlayerViewQueuedCharacter.tpl';
    public const PUBLIC_QUEUED_NEWROUND = self::IT_PATH . 'ITPlayerViewQueuedNewRound.tpl';
}
