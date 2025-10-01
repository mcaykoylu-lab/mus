<?php if(!defined('ABSPATH')) exit; ?>
<header>
	<div id="header">
		<div class="innerContainer">
			<div id="logo">
				<?php if(is_home()) : $tag = "h1"; else : $tag = "span"; endif; ?>
				<?php echo "<$tag>"; ?><a href="<?php bloginfo('url'); ?>">
					<div class="desktopLogo"><?php safirLogo("logo") ?></div>
					<div class="mobileLogo"><?php safirLogo("footerlogo") ?></div>
				</a><?php echo "</$tag>"; ?>
			</div>
			<div id="menuGroup">
				<div id="menu">
					<?php
					if(wp_is_mobile() && safir_nav_menu('mobilemenu')) {
						echo safir_nav_menu('mobilemenu');
					} else {
						echo safir_nav_menu('mainmenu');
					}
					?>
				</div>
			</div>
			<?php if(xoption("showSearch")) : ?>
				<div id="headerSearch">
					<form method="get" id="safir-searchform" action="<?php bloginfo('url'); ?>">
						<input type="text" name="s" id="s" value="<?php echo get_search_query() ? get_search_query() : _e("Arama yap...", "atlas") ?>" onblur="if(this.value=='') this.value=this.defaultValue;" onfocus="if(this.value==this.defaultValue) this.value='';" />
						<button type="submit"><?php themeIcon("search") ?></button>
					</form>
				</div>
			<?php endif; ?>
			<div id="mobileHeaderBlock">
				<?php if( (wp_is_mobile() && xoption('hideMobilePhone')) == false ) : ?>
					<?php if($x = xoption('mobilePhone')) : ?>
						<a href="tel:<?php echo str_replace(" ", "", $x) ?>" class="button phone"><?php themeIcon("phone") ?></a>
					<?php endif; ?>
				<?php endif; ?>
				<?php if( (wp_is_mobile() && xoption('hideMobileEmail')) == false ) : ?>
					<?php if($x = xoption('mobileEmail')) : ?>
						<a href="mailto:<?php echo $x ?>" class="button email"><?php themeIcon("email") ?></a>
					<?php endif; ?>
				<?php endif; ?>
				<?php if( (wp_is_mobile() && xoption('hideMobileInfo')) == false ) : ?>
					<span class="button info"><?php themeIcon("info") ?><?php themeIcon("close") ?></span>
				<?php endif; ?>
				<span class="button toggleMenu close">
					<?php themeIcon("menu") ?>
					<?php themeIcon("close") ?>
				</span>
			</div>
		</div>
	</div>
</header>
