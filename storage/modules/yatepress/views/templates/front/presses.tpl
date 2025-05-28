{**
 * Yatepress - Press List Template
 * 
 * @author Yateo
 * @module yatepress
 * @version 1.0.0
 *}

{extends file='page.tpl'}

{block name='page_title'}
  <h1 class="h1">{l s='Press List' mod='yatepress'}</h1>
{/block}

{block name='page_content'}
  <div class="yatepress-entities-list">

    {* Filtres et recherche *}
    <div class="row mb-4">
      <div class="col-12">
        <div class="search-filters card">
          <div class="card-body">
            <form method="get" action="{$link->getModuleLink('yatepress', 'presses')}">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="search">{l s='Search' mod='yatepress'}</label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           class="form-control" 
                           placeholder="{l s='Search presses...' mod='yatepress'}"
                           value="{$smarty.get.search|escape:'htmlall':'UTF-8'}">
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label for="active">{l s='Status' mod='yatepress'}</label>
                    <select id="active" name="active" class="form-control">
                      <option value="">{l s='All' mod='yatepress'}</option>
                      <option value="1" {if $smarty.get.active == '1'}selected{/if}>{l s='Active' mod='yatepress'}</option>
                      <option value="0" {if $smarty.get.active == '0'}selected{/if}>{l s='Inactive' mod='yatepress'}</option>
                    </select>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="form-group">
                    <label>&nbsp;</label>
                    <div>
                      <button type="submit" class="btn btn-primary">
                        <i class="material-icons">search</i>
                        {l s='Search' mod='yatepress'}
                      </button>
                      <a href="{$link->getModuleLink('yatepress', 'presses')}" class="btn btn-secondary">
                        <i class="material-icons">clear</i>
                        {l s='Reset' mod='yatepress'}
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
                    <a href="{$link->getModuleLink('yatepress', 'press', ['pressId' => $entity.id])}">
                      {$entity.title|escape:'htmlall':'UTF-8'}
                    </a>
                  </h5>

                  <p class="card-text">
                    {$entity.description|truncate:150:'...'|escape:'htmlall':'UTF-8'}
                  </p>

                  <div class="entity-meta">
                    <span class="badge badge-{if $entity.active}success{else}secondary{/if}">
                      {if $entity.active}{l s='Active' mod='yatepress'}{else}{l s='Inactive' mod='yatepress'}{/if}
                    </span>

                  </div>
                </div>

                <div class="card-footer">
                  <a href="{$link->getModuleLink('yatepress', 'press', ['pressId' => $entity.id])}" 
                     class="btn btn-primary btn-sm">
                    <i class="material-icons">visibility</i>
                    {l s='View details' mod='yatepress'}
                  </a>

                  {* Hook pour ajouter des actions supplémentaires *}
                  {hook h='displayPressListActions' entity=$entity}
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
            <nav aria-label="{l s='Press pagination' mod='yatepress'}">
              <ul class="pagination justify-content-center">

                {* Bouton précédent *}
                {if $pagination.current_page > 1}
                  <li class="page-item">
                    <a class="page-link" href="{$pagination.prev_url}" aria-label="{l s='Previous' mod='yatepress'}">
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
                    <a class="page-link" href="{$pagination.next_url}" aria-label="{l s='Next' mod='yatepress'}">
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
            <h4>{l s='No presses found' mod='yatepress'}</h4>
            <p>{l s='There are currently no presses to display.' mod='yatepress'}</p>
          </div>
        </div>
      </div>
    {/if}

  </div>
{/block}

{block name='page_footer'}
  {* Hook pour ajouter du contenu supplémentaire *}
  {hook h='displayPressListFooter' entities=$entities}
{/block}

{* CSS spécifique au module *}
{block name='stylesheets'}
  {$parent_stylesheets}
  <link rel="stylesheet" href="{$urls.base_url}modules/yatepress/views/assets/css/app.css">
{/block}

{* JavaScript spécifique au module *}
{block name='javascript_bottom'}
  {$parent_javascript}
  <script src="{$urls.base_url}modules/yatepress/views/assets/js/app.js"></script>
  <script src="{$urls.base_url}modules/yatepress/views/assets/js/press.bundle.js"></script>
{/block}
