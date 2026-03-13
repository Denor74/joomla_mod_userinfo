<?php
defined('_JEXEC') or die;
?>
<div class="mod_userinfo<?php echo htmlspecialchars($params->get('moduleclass_sfx')); ?>">
	
	<?php echo JText::_('MOD_USERINFO_AUTHORIZATION_USER');?>
    <?php if ($displayName) : ?>
        <span><?php echo htmlspecialchars($displayName); ?></span>
    <?php else : ?>
        <span><?php echo JText::_('MOD_USERINFO_GUEST') ?></span>
    <?php endif; ?>
</div>