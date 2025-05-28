{**
 * Yatepress - DisplayHome Hook Template
 * 
 * @author Yateo
 * @module yatepress
 * @hook displayhome
 * @version 1.0.0
 *}

{* Template pour hook d'affichage *}
<div class="yatepress-hook yatepress-displayhome" data-hook="displayhome">


  {* Affichage avec entité liée *}
  <div class="hook-entity-content">
    <div class="hook-header">
      <h3 class="hook-title">{l s='Display Home' mod='yatepress'}</h3>
    </div>

    <div class="hook-body">
      <div class="entity-title">
        <h4>{$entity.title|escape:'htmlall':'UTF-8'}</h4>
      </div>

      <div class="entity-description">
        <p>{$entity.description|nl2br nofilter}</p>
      </div>

      <div class="entity-fields">
            <div class="hook-field-title">
        <span class="field-label">Title:</span>
        <span class="field-value">{{$entity.title}}</span>
    </div>
    <div class="hook-field-description">
        <span class="field-label">Description:</span>
        <span class="field-value">{{$entity.description|nl2br nofilter}}</span>
    </div>
    <div class="hook-field-active">
        <span class="field-label">Active:</span>
        <span class="field-value">{{if $entity.active}}Oui{{else}}Non{{/if}}</span>
    </div>
    <div class="hook-field-rating">
        <span class="field-label">Rating:</span>
        <span class="field-value">{{$entity.rating}}</span>
    </div>
    <div class="hook-field-position">
        <span class="field-label">Position:</span>
        <span class="field-value">{{$entity.position}}</span>
    </div>

      </div>

    </div>

    <div class="hook-footer">
      {* Actions spécifiques au hook *}
      <div class="hook-actions">
        {* Exemple d'action *}
        <a href="#" class="btn btn-primary btn-sm hook-action" data-action="view-more">
          {l s='View more' mod='yatepress'}
        </a>
      </div>
    </div>
  </div>

  {{ else }}
  {* Affichage simple sans entité *}
  <div class="hook-simple-content">
    <div class="hook-message">
      <h4>{l s='Display Home' mod='yatepress'}</h4>
      <p>{l s='Content for displayhome hook' mod='yatepress'}</p>

      {* Contenu personnalisé du hook *}
      <div class="hook-custom-content">
        {* Ajoutez ici votre contenu spécifique *}
      </div>
    </div>
  </div>

</div>

{* CSS spécifique au hook *}
<style>
.yatepress-hook {
    margin: 15px 0;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background-color: #f9f9f9;
}

.yatepress-hook .hook-title {
    margin-bottom: 10px;
    color: #333;
    font-size: 1.2em;
}

.yatepress-hook .hook-image {
    max-width: 100%;
    height: auto;
    margin-bottom: 10px;
}

.yatepress-hook .hook-field-* {
    margin-bottom: 8px;
}

.yatepress-hook .field-label {
    font-weight: bold;
    margin-right: 5px;
}

.yatepress-hook .hook-actions {
    margin-top: 15px;
}

.yatepress-hook .hook-action {
    margin-right: 10px;
}
</style>

{* JavaScript spécifique au hook *}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation du hook displayhome
    const hookElement = document.querySelector('.yatepress-displayhome');

    if (hookElement) {
        // Gestion des actions du hook
        const actions = hookElement.querySelectorAll('.hook-action');
        actions.forEach(function(action) {
            action.addEventListener('click', function(e) {
                e.preventDefault();
                const actionType = this.getAttribute('data-action');

                // Traitement des actions
                switch(actionType) {
                    case 'view-more':
                        console.log('View more action for displayhome');
                        break;
                    default:
                        console.log('Unknown action:', actionType);
                }
            });
        });

        // Hook personnalisé pour displayhome
    }
});
</script>


