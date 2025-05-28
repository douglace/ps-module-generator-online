{**
 * Gcblog - Article List Template
 * 
 * @author Dilios
 * @module gcblog
 * @version 1.0.0
 *}

{extends file='page.tpl'}

{block name='page_title'}
  <h1 class="h1">{l s='Article List' mod='gcblog'}</h1>
{/block}

{block name='page_content'}
  <div class="gcblog-entities-list">

    {* Filtres et recherche *}
    <div class="row mb-4">
      <div class="col-12">
        <div class="search-filters card">
          <div class="card-body">
            <form method="get" action="{$link->getModuleLink('gcblog', 'articles')}">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="search">{l s='Search' mod='gcblog'}</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           class="form-control" 
                           placeholder="{l s='Search articles...' mod='gcblog'}"
                           value="{$smarty.get.search|escape:'htmlall':'UTF-8'}">
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="active">{l s='Status' mod='gcblog'}</label>
                    <select id="active" name="active" class="form-control">
                      <option value="">{l s='All' mod='gcblog'}</option>
                      <option value="1" {if $smarty.get.active == '1'}selected{/if}>{l s='Active' mod='gcblog'}</option>
                      <option value="0" {if $smarty.get.active == '0'}selected{/if}>{l s='Inactive' mod='gcblog'}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label>&nbsp;</label>
                    <div>
                      <button type="submit" class="btn btn-primary">
                        <i class="material-icons">search</i>
                        {l s='Search' mod='gcblog'}
                      </button>
                      <a href="{$link->getModuleLink('gcblog', 'articles')}" class="btn btn-secondary">
                        <i class="material-icons">clear</i>
                        {l s='Reset' mod='gcblog'}
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    {* Liste des entités *}
    {if $entities && count($entities) > 0}
      <div class="entities-grid">
        <div class="row">
          {foreach from=$entities item=entity}
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
              <div class="entity-card card h-100">

                <div class="card-body">
                  <h5 class="card-title">
                    <a href="{$link->getModuleLink('gcblog', 'article', ['articleId' => $entity.id])}">
                      {$entity.title|escape:'htmlall':'UTF-8'}
                    </a>
                  </h5>

                  <p class="card-text">
                    {$entity.description|truncate:150:'...'|escape:'htmlall':'UTF-8'}
                  </p>

                  <div class="entity-meta">
                    <span class="badge badge-{if $entity.active}success{else}secondary{/if}">
                      {if $entity.active}{l s='Active' mod='gcblog'}{else}{l s='Inactive' mod='gcblog'}{/if}
                    </span>

                  </div>
                </div>

                <div class="card-footer">
                  <a href="{$link->getModuleLink('gcblog', 'article', ['articleId' => $entity.id])}" 
                     class="btn btn-primary btn-sm">
                    <i class="material-icons">visibility</i>
                    {l s='View details' mod='gcblog'}
                  </a>

                  {* Hook pour ajouter des actions supplémentaires *}
                  {hook h='displayArticleListActions' entity=$entity}
                </div>

              </div>
            </div>
          {/foreach}
        </div>
      </div>

      {* Pagination *}
      {if $pagination && $pagination.total_pages > 1}
        <div class="row mt-4">
          <div class="col-12">
            <nav aria-label="{l s='Article pagination' mod='gcblog'}">
              <ul class="pagination justify-content-center">

                {* Bouton précédent *}
                {if $pagination.current_page > 1}
                  <li class="page-item">
                    <a class="page-link" href="{$pagination.prev_url}" aria-label="{l s='Previous' mod='gcblog'}">
                      <span aria-hidden="true">&laquo;</span>
                    </a>
                  </li>
                {else}
                  <li class="page-item disabled">
                    <span class="page-link">&laquo;</span>
                  </li>
                {/if}

                {* Numéros de pages *}
                {for $page=1 to $pagination.total_pages}
                  {if $page == $pagination.current_page}
                    <li class="page-item active">
                      <span class="page-link">{$page}</span>
                    </li>
                  {else}
                    <li class="page-item">
                      <a class="page-link" href="{$pagination.page_urls[$page]}">{$page}</a>
                    </li>
                  {/if}
                {/for}

                {* Bouton suivant *}
                {if $pagination.current_page < $pagination.total_pages}
                  <li class="page-item">
                    <a class="page-link" href="{$pagination.next_url}" aria-label="{l s='Next' mod='gcblog'}">
                      <span aria-hidden="true">&raquo;</span>
                    </a>
                  </li>
                {else}
                  <li class="page-item disabled">
                    <span class="page-link">&raquo;</span>
                  </li>
                {/if}

              </ul>
            </nav>
          </div>
        </div>
      {/if}

    {else}
      {* Message si aucune entité *}
      <div class="row">
        <div class="col-12">
          <div class="alert alert-info text-center">
            <i class="material-icons">info</i>
            <h4>{l s='No articles found' mod='gcblog'}</h4>
            <p>{l s='There are currently no articles to display.' mod='gcblog'}</p>
          </div>
        </div>
      </div>
    {/if}

  </div>
{/block}

{block name='page_footer'}
  {* Hook pour ajouter du contenu supplémentaire *}
  {hook h='displayArticleListFooter' entities=$entities}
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
