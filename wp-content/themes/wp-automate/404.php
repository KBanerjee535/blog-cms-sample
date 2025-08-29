<?php
	get_header(); 
?>
<div class="errorPage-wrapper">
	<div class="error-content">		
		<?php 
				$page_404_text=wpautomate_get_option('404-page-text');
				if(empty($page_404_text))
				{
					$page_404_text='';
				}	
		?>
		<?php printf('%s',$page_404_text); ?>
		<a href="<?php echo site_url('/'); ?>" class="button-medium button-medium--red"><?php esc_html_e('Back to HOME','wpautomate'); ?></a>
	</div>
</div>
<?php get_footer(); ?>
