{**
 * Democonfiguration - Configuration Template
 * 
 * @author Vexi
 * @module democonfiguration
 * @version 1.0.0
 *}

<div class="panel">
    <div class="panel-heading">
        <i class="icon-cogs"></i>
        {l s='Configuration' mod='democonfiguration'}
    </div>
    
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                
                {* Message de bienvenue *}
                <div class="alert alert-info">
                    <h4>{l s='Welcome to Democonfiguration!' mod='democonfiguration'}</h4>
                    <p>{l s='This module is now installed and ready to be configured.' mod='democonfiguration'}</p>
                </div>
                
                {* Section de configuration principale *}
                <div class="form-wrapper">
                    <div class="form-group">
                        <h3>{l s='Module Configuration' mod='democonfiguration'}</h3>
                        <p class="help-block">
                            {l s='Configure your module settings below.' mod='democonfiguration'}
                        </p>
                    </div>
                    
                    {* Formulaire de configuration *}
                    <form id="democonfiguration-configuration-form" class="defaultForm form-horizontal" method="post">
                        
                        <div class="form-group">
                            <label class="control-label col-lg-3">
                                {l s='Module Status' mod='democonfiguration'}
                            </label>
                            <div class="col-lg-9">
                                <span class="switch prestashop-switch fixed-width-lg">
                                    <input type="radio" name="democonfiguration_enabled" id="democonfiguration_enabled_on" value="1" checked="checked">
                                    <label for="democonfiguration_enabled_on">{l s='Yes' mod='democonfiguration'}</label>
                                    <input type="radio" name="democonfiguration_enabled" id="democonfiguration_enabled_off" value="0">
                                    <label for="democonfiguration_enabled_off">{l s='No' mod='democonfiguration'}</label>
                                    <a class="slide-button btn"></a>
                                </span>
                                <p class="help-block">
                                    {l s='Enable or disable the module functionality.' mod='democonfiguration'}
                                </p>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="control-label col-lg-3">
                                {l s='Debug Mode' mod='democonfiguration'}
                            </label>
                            <div class="col-lg-9">
                                <span class="switch prestashop-switch fixed-width-lg">
                                    <input type="radio" name="democonfiguration_debug" id="democonfiguration_debug_on" value="1">
                                    <label for="democonfiguration_debug_on">{l s='Yes' mod='democonfiguration'}</label>
                                    <input type="radio" name="democonfiguration_debug" id="democonfiguration_debug_off" value="0" checked="checked">
                                    <label for="democonfiguration_debug_off">{l s='No' mod='democonfiguration'}</label>
                                    <a class="slide-button btn"></a>
                                </span>
                                <p class="help-block">
                                    {l s='Enable debug mode for development purposes.' mod='democonfiguration'}
                                </p>
                            </div>
                        </div>
                        
                        <div class="panel-footer">
                            <button type="submit" value="1" id="configuration_form_submit_btn" name="submitDemoconfigurationConfiguration" class="btn btn-default pull-right">
                                <i class="process-icon-save"></i>
                                {l s='Save' mod='democonfiguration'}
                            </button>
                        </div>
                        
                    </form>
                </div>
                
                {* Section d'aide *}
                <div class="alert alert-warning">
                    <h4>{l s='Need Help?' mod='democonfiguration'}</h4>
                    <p>{l s='For more information about this module, please refer to the documentation.' mod='democonfiguration'}</p>
                    <ul>
                        <li>{l s='Check the module documentation' mod='democonfiguration'}</li>
                        <li>{l s='Contact support if you encounter any issues' mod='democonfiguration'}</li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
</div>

{* CSS spécifique au module *}
<style>
.democonfiguration-configuration {
    margin: 20px 0;
}

.democonfiguration-configuration .form-wrapper {
    background: #fff;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 20px;
}

.democonfiguration-configuration .help-block {
    color: #737373;
    font-size: 12px;
    margin-top: 5px;
}
</style>

{* JavaScript pour la configuration *}
<script>
$(document).ready(function() {
    // Gestion du formulaire de configuration
    $('#democonfiguration-configuration-form').on('submit', function(e) {
        // Validation ou traitement spécifique si nécessaire
        console.log('Democonfiguration configuration form submitted');
    });
    
    // Autres interactions JavaScript si nécessaire
});
</script>
