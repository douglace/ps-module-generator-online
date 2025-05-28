{**
 * Gcblog - Article Detail Template
 * 
 * @author Dilios
 * @module gcblog
 * @version 1.0.0
 *}

{extends file='page.tpl'}

{block name='page_title'}
  <h1 class="h1">
    {$entity.title|escape:'htmlall':'UTF-8'}
    {{ else }}
    Article #{$entity.id}

  </h1>
{/block}

{block name='page_content'}
  <div class="gcblog-entity-detail">
    <div class="row">

      <div class="col-md-{{ if hasImage }}6{{ else }}12{{ /if }}">
        <div class="entity-info">

          <div class="entity-title">
            <h2>{$entity.title|escape:'htmlall':'UTF-8'}</h2>
          </div>

          <div class="entity-description">
            <div class="content">
              {$entity.description|nl2br nofilter}
            </div>
          </div>

          <div class="entity-details">
                <div class="field-title">
        <label>Title:</label>
        <div class="content">{{$entity.title}}</div>
    </div>

    <div class="field-description">
        <label>Description:</label>
        <div class="content">{{$entity.description|nl2br nofilter}}</div>
    </div>

    <div class="field-description_short">
        <label>Description Short:</label>
        <div class="content">{{$entity.description_short|nl2br nofilter}}</div>
    </div>

    <div class="field-active">
        <label>Active:</label>
        <div class="content">{{if $entity.active}}Oui{{else}}Non{{/if}}</div>
    </div>

    <div class="field-category_id">
        <label>Category Id:</label>
        <div class="content">{{$entity.category_id}}</div>
    </div>


          </div>

        </div>
      </div>

    </div>

    <div class="row mt-4">
      <div class="col-12">
        <div class="entity-actions">
          <a href="{$link->getModuleLink('gcblog', 'articles')}" class="btn btn-secondary">
            <i class="material-icons">arrow_back</i>
            {l s='Back to list' mod='gcblog'}
          </a>

          {* Boutons d'action supplémentaires si nécessaire *}
          {hook h='displayArticleActions' entity=$entity}
        </div>
      </div>
    </div>

  </div>
{/block}

{block name='page_footer'}
  {* Hook pour ajouter du contenu supplémentaire *}
  {hook h='displayArticleFooter' entity=$entity}
{/block}

{* CSS spécifique au module *}
{block name='stylesheets'}
  {$parent_stylesheets}
  <link rel="stylesheet" href="{$urls.base_url}modules/gcblog/views/assets/css/app.css">
{/block}

{* JavaScript spécifique au module *}
{block name='javascript_bottom'}
  {$parent_javascript}
  <script src="{$urls.base_url}modules/gcblog/views/assets/js/app.js"></script>
  <script src="{$urls.base_url}modules/gcblog/views/assets/js/article.bundle.js"></script>
{/block}
