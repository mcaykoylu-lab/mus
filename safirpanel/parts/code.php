<?php if(!defined('ABSPATH')) exit; ?>
<?php
$isReklam = isset($value['noad']) ? false : true; 
?>
<div class="safirpanelItem aligntop codeeditor">
    <div class="desc">
        <div class="text">
            <div class="title"><?php echo $value['title']; ?></div>
            <?php if (isset($value['desc'])) echo("<div class=\"info\">" . $value['desc'] . "</div>"); ?>
        </div>
        <?php if($isReklam) : ?>
            <span class="createAdButton" data-editorid="safir_code_<?php echo $key; ?>">REKLAM KODU OLUŞTUR</span>
        <?php endif; ?>
    </div>
    <div class="formitem">
        <textarea id="safir_code_<?php echo $key; ?>"  class="safircode" name="<?php echo SAFIR_THEME_SLUG . "_" . $key; ?>"><?php echo htmlentities(xoption($key)); ?></textarea>
    </div>
</div>
