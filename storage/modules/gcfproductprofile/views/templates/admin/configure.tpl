{**
 * Gcfproductprofile - Configuration Template
 * 
 * @author Dilios
 * @module gcfproductprofile
 * @version 1.0.0
 *}

<div class="panel">
    <div class="panel-heading">
        <i class="icon-cogs"></i>
        {l s='Configuration' mod='gcfproductprofile'}
    </div>
    
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                
                {* Message de bienvenue *}
                <div class="alert alert-info">
                    <h4>{l s='Welcome to Gcfproductprofile!' mod='gcfproductprofile'}</h4>
                    <p>{l s='This module is now installed and ready to be configured.' mod='gcfproductprofile'}</p>
                </div>
                
                {* Section de configuration principale *}
                <div class="form-wrapper">
                    <div class="form-group">
                        <h3>{l s='Module Configuration' mod='gcfproductprofile'}</h3>
                        <p class="help-block">
                            {l s='Configure your module settings below.' mod='gcfproductprofile'}
                        </p>
                    </div>
                    
                    {* Formulaire de configuration *}
                    <form id="gcfproductprofile-configuration-form" class="defaultForm form-horizontal" method="post">
                        
                        <div class="form-group">
                            <label class="control-label col-lg-3">
                                {l s='Module Status' mod='gcfproductprofile'}
                            </label>
                            <div class="col-lg-9">
                                <span class="switch prestashop-switch fixed-width-lg">
                                    <input type="radio" name="gcfproductprofile_enabled" id="gcfproductprofile_enabled_on" value="1" checked="checked">
                                    <label for="gcfproductprofile_enabled_on">{l s='Yes' mod='gcfproductprofile'}</label>
                                    <input type="radio" name="gcfproductprofile_enabled" id="gcfproductprofile_enabled_off" value="0">
                                    <label for="gcfproductprofile_enabled_off">{l s='No' mod='gcfproductprofile'}</label>
                                    <a class="slide-button btn"></a>
                                </span>
                                <p class="help-block">
                                    {l s='Enable or disable the module functionality.' mod='gcfproductprofile'}
                                </p>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="control-label col-lg-3">
                                {l s='Debug Mode' mod='gcfproductprofile'}
                            </label>
                            <div class="col-lg-9">
                                <span class="switch prestashop-switch fixed-width-lg">
                                    <input type="radio" name="gcfproductprofile_debug" id="gcfproductprofile_debug_on" value="1">
                                    <label for="gcfproductprofile_debug_on">{l s='Yes' mod='gcfproductprofile'}</label>
                                    <input type="radio" name="gcfproductprofile_debug" id="gcfproductprofile_debug_off" value="0" checked="checked">
                                    <label for="gcfproductprofile_debug_off">{l s='No' mod='gcfproductprofile'}</label>
                                    <a class="slide-button btn"></a>
                                </span>
                                <p class="help-block">
                                    {l s='Enable debug mode for development purposes.' mod='gcfproductprofile'}
                                </p>
                            </div>
                        </div>
                        
                        <div class="panel-footer">
                            <button type="submit" value="1" id="configuration_form_submit_btn" name="submitGcfproductprofileConfiguration" class="btn btn-default pull-right">
                                <i class="process-icon-save"></i>
                                {l s='Save' mod='gcfproductprofile'}
                            </button>
                        </div>
                        
                    </form>
                </div>
                
                {* Section d'aide *}
                <div class="alert alert-warning">
                    <h4>{l s='Need Help?' mod='gcfproductprofile'}</h4>
                    <p>{l s='For more information about this module, please refer to the documentation.' mod='gcfproductprofile'}</p>
                    <ul>
                        <li>{l s='Check the module documentation' mod='gcfproductprofile'}</li>
                        <li>{l s='Contact support if you encounter any issues' mod='gcfproductprofile'}</li>
                    </ul>
                </div>
                
            </div>
        </div>
    </div>
</div>

{* CSS spécifique au module *}
<style>
.gcfproductprofile-configuration {
    margin: 20px 0;
}

.gcfproductprofile-configuration .form-wrapper {
    background: #fff;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 20px;
}

.gcfproductprofile-configuration .help-block {
    color: #737373;
    font-size: 12px;
    margin-top: 5px;
}
</style>

{* JavaScript pour la configuration *}
<script>
$(document).ready(function() {
    // Gestion du formulaire de configuration
    $('#gcfproductprofile-configuration-form').on('submit', function(e) {
        // Validation ou traitement spécifique si nécessaire
        console.log('Gcfproductprofile configuration form submitted');
    });
    
    // Autres interactions JavaScript si nécessaire
});
</script>
