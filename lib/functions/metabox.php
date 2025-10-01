<?php if(!defined('ABSPATH')) exit; ?>
<?php
function safir_metabox_data() {
	$metaboxes = [
		"fiyat" => [
			"type" => "text",
			"text" => 'Ürün Fiyatı',
		],
		"hideSidebar" => [
			"type" => "checkbox",
			"text" => 'Bu yazı/sayfada sidebarı gizle',
		],
	];
	$metaboxes = apply_filters( 'safirGetMetaboxes', $metaboxes );
	return $metaboxes;
}

function safir_add_meta_box() { 
	add_meta_box(
		'custom_post_metabox',
		'Diğer Ayarlar',
		'safir_display_meta_box',
		['post', 'page'],
		'normal',
		'core'
	);
}
add_action( 'add_meta_boxes', 'safir_add_meta_box' );
	
function safir_display_meta_box( $post ) {
	wp_nonce_field( plugin_basename(__FILE__), 'safir_nonce_field' );
	$metaboxes = safir_metabox_data();
	foreach($metaboxes as $metabox => $data) {
		$currentValue = "";
		switch($data['type']) {
			case "text" :
				$currentValue = get_post_meta( $post->ID, $metabox, true );
				?>
				<div style="background: #eee; padding: 20px; border-bottom: 1px solid #ddd">
					<b><?php echo $data['text'] ?></b>
					<input type="text" name="<?php echo $metabox ?>" value="<?php echo $currentValue ?>" />
				</div>
				<?php
			break;
			case "checkbox" :
				$currentValue = get_post_meta( $post->ID, $metabox, true );
				?>
				<div style="background: #eee; padding: 20px; border-bottom: 1px solid #ddd">
					<label>
						<input type="checkbox" name="<?php echo $metabox ?>" value="1" <?php if($currentValue == 1) echo "checked"; ?> />
						<?php echo $data['text'] ?>
					</label>
					</div>
				<?php
			break;
		}
	}
}
	
function safir_save_meta_box_data( $post_id ) {
	if ( safir_user_can_save( $post_id, 'safir_nonce_field' ) ) {
		$metaboxes = safir_metabox_data();
		foreach($metaboxes as $metabox => $data) {
			if ( isset( $_POST[$metabox] ) ) {
				$value = stripslashes( strip_tags( $_POST[$metabox] ) );
				if($value == "") {
					delete_post_meta( $post_id, $metabox, $value );
				} else {
					update_post_meta( $post_id, $metabox, $value );
				}
			} else {
				delete_post_meta( $post_id, $metabox );
			}	
		}
	}
}
add_action( 'save_post', 'safir_save_meta_box_data' );
			
function safir_user_can_save( $post_id, $nonce ) {
	$is_autosave = wp_is_post_autosave( $post_id );
	$is_revision = wp_is_post_revision( $post_id );
	$is_valid_nonce = ( isset( $_POST[ $nonce ] ) && wp_verify_nonce( $_POST [ $nonce ], plugin_basename( __FILE__ ) ) );
	return ! ( $is_autosave || $is_revision ) && $is_valid_nonce;	 
}
			
// Category Meta

add_action ( 'edit_category_form_fields', 'safir_edit_category_image');
function safir_edit_category_image( $tag ) {
	$t_id = $tag->term_id;
	$cat_image = get_option( "category_".$t_id ."_image" );
	$catSidebar = get_option("category_".$t_id."_sidebar");
	?>

	<tr class="form-field">
		<th scope="row">
			<label for="cat_image">Kategori Resim Adresi</label>
		</th>
		<td>
			<div class="imageButtonContainer">
				<input name="cat_image" id="cat_image" type="text" value="<?php echo $cat_image ? $cat_image : ''; ?>">
				<a class="button mediaButton select URL">Resim Seç</a>
				<img style="display:block; max-width: 100%; padding:10px; margin-top:10px; background:#ddd" src="<?php echo $cat_image ? $cat_image : ''; ?>">
				<p class="description">Resimli kategoriler bileşeni için bir resim adresi giriniz. (Resimli Kategoriler bileşenini kullanmıyorsanız boş bırakabilirsiniz.)</p>
			</div>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row">
			<label for="catSidebar">Sidebar Tercihi</label>
			<div style="font-size: smaller; margin-top:5px; font-weight:normal;">Sadece bu kategori için sidebarı pasif edebilirsiniz.
		</div>
		</th>
		<td>
			<label><input type="checkbox" name="catSidebar" value="1" <?php if ($catSidebar == 1) echo "checked"; ?>>Bu kategoride sidebar gösterme</label>
			<?php if(xoption("sidebarPosition") == "noSidebar") : ?>
			<p><b>Dikkat: Safirpanelde şu anda sidebar gösterimi pasif durumda, bu seçenek aktifken tüm site çapında sidebarlar gizlenir. Sidebarları göstermek için safirpanelden bu ayarı aktif etmelisiniz.</b></p>
			<?php endif; ?>

		</td>
	</tr>
	<?php
}
add_action ( 'edited_category', 'safir_save_category_image');

function safir_save_category_image( $term_id ) {
	$t_id = $term_id;
	$cat_image = get_option( "category_" . $t_id . "_image");
	if (isset($_POST['cat_image'])){
		$cat_image = $_POST['cat_image'];
		update_option( "category_" . $t_id . "_image", $cat_image );
	}
	if (isset($_POST['catSidebar'])) {
		update_option("category_".$t_id."_sidebar", $_POST['catSidebar']);
	} else {
		delete_option("category_".$t_id."_sidebar");
	}
}

// Attachment Metas

add_filter( 'attachment_fields_to_edit', 'sfr_edit_attachment_metas', 10, 2 );
function sfr_edit_attachment_metas( $fields, $post ) {
	$meta0 = get_post_meta( $post->ID, 'position', true );
	$meta1 = get_post_meta( $post->ID, 'facebook', true );
	$meta2 = get_post_meta( $post->ID, 'twitter', true );
	$meta3 = get_post_meta( $post->ID, 'instagram', true );
	$fields['position'] = array(
		'label' =>  'Personel Ünvanı',
		'input' => 'text',
		'value' => $meta0,
		'show_in_edit' => true,
	);
	$fields['facebook'] = array(
		'label' =>  'Facebook Adresi',
		'input' => 'text',
		'value' => $meta1,
		'show_in_edit' => true,
	);
	$fields['twitter'] = array(
		'label' =>  'Twitter Adresi',
		'input' => 'text',
		'value' => $meta2,
		'show_in_edit' => true,
	);
	$fields['instagram'] = array(
		'label' =>  'Instagram Adresi',
		'input' => 'text',
		'value' => $meta3,
		'show_in_edit' => true,
	);
	return $fields;
}

add_action( 'wp_ajax_save-attachment-compat', 'sfr_attachment_meta_fields', 0, 1 );
function sfr_attachment_meta_fields() {
	$post_id = $_POST['id'];
	$meta0 = $_POST['attachments'][ $post_id ]['position'];
	$meta1 = $_POST['attachments'][ $post_id ]['facebook'];
	$meta2 = $_POST['attachments'][ $post_id ]['twitter'];
	$meta3 = $_POST['attachments'][ $post_id ]['instagram'];
	update_post_meta( $post_id , 'position', $meta0 );
	update_post_meta( $post_id , 'facebook', $meta1 );
	update_post_meta( $post_id , 'twitter', $meta2 );
	update_post_meta( $post_id , 'instagram', $meta3 );
	clean_post_cache( $post_id );
}

add_action( 'edit_attachment', 'sfr_update_attachment_meta', 1 );
function sfr_update_attachment_meta( $post_id ) {
	$position = isset( $_POST['attachments'][ $post_id ]['position'] ) ? $_POST['attachments'][ $post_id ]['position'] : false;
	$facebook = isset( $_POST['attachments'][ $post_id ]['facebook'] ) ? $_POST['attachments'][ $post_id ]['facebook'] : false;
	$twitter = isset( $_POST['attachments'][ $post_id ]['twitter'] ) ? $_POST['attachments'][ $post_id ]['twitter'] : false;
	$instagram = isset( $_POST['attachments'][ $post_id ]['instagram'] ) ? $_POST['attachments'][ $post_id ]['instagram'] : false;
	update_post_meta( $post_id, 'position', $position );
	update_post_meta( $post_id, 'facebook', $facebook );
	update_post_meta( $post_id, 'twitter', $twitter );
	update_post_meta( $post_id, 'instagram', $instagram );
	return;
}

