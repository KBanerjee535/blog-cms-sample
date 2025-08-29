<?php
/****************ONLY FOR POSTS*****************/

/*********************QUOTE********************/
add_action( 'cmb2_admin_init', 'wpautomate_quote_metabox' );
function wpautomate_quote_metabox()
{

	$prefix = '_wpautomate_';
	$cmb_quote = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-quote-format',
		'title'         => esc_html__( 'Quote Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );

	$cmb_quote->add_field( array(
						 'name' => esc_html__( 'Post Format :Quote','wpautomate'),
						 'id'   => $prefix . 'post_format_quote',
						 'type' => 'title',
						 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
						 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
			 ) );

	$cmb_quote->add_field( array(
							'name'    => esc_html__( 'Author Name','wpautomate'),
							'id'      => $prefix . 'itb-quote-author',
							'type'    => 'text',
							'before_row' => '<div class="metabox-accordion-content">', // start tab
					) );

	$cmb_quote->add_field( array(
						'name' => esc_html__( 'Enter Your Quotation','wpautomate'),
						'id'   => $prefix . 'itb-quote',
						'type' => 'textarea',
						'after_row' =>'</div></div>'
				 ) );


}
/*********************QUOTE ENDS********************/

/*********************CHAT STARTS********************/
add_action( 'cmb2_admin_init', 'wpautomate_chat_metabox' );
function wpautomate_chat_metabox()
{
	$prefix = '_wpautomate_';
	$cmb_quote = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-chat-format',
		'title'         => esc_html__( 'Chat Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );

	$cmb_quote->add_field( array(
						 'name' => 'Post Format :Chat',
						 'id'   => $prefix . 'chat_format',
						 'type' => 'title',
						 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
						 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
			 ) );

	$cmb_quote->add_field( array(
							'name'    => 'Conversation',
							'id'      => $prefix . 'itb-chat-conversation',
							'type'    => 'wysiwyg',
							'before_row' => '<div class="metabox-accordion-content">', // start tab
							'after_row' =>'</div></div>'
					) );
}
/*********************CHAT ENDS********************/


/*********************STATUS STARTS********************/
add_action( 'cmb2_admin_init', 'wpautomate_status_metabox' );
function wpautomate_status_metabox()
{
	$prefix = '_wpautomate_';
	$cmb_quote = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-status-format',
		'title'         => esc_html__( 'Status Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );
	$cmb_quote->add_field( array(
						 'name' => 'Post Format :Status',
						 'id'   => $prefix . 'post_format_status',
						 'type' => 'title',
						 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
						 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
			 ) );

	$cmb_quote->add_field( array(
							'name'    => 'Enter Your Status',
							'id'      => $prefix . 'itb-status-field',
							'type'    => 'wysiwyg',
							'before_row' => '<div class="metabox-accordion-content">', // start tab
							'after_row' =>'</div></div>'
					) );
}
/*********************STATUS ENDS********************/


/*********************Gallery FORMAT STARTS********************/

add_action( 'cmb2_admin_init', 'wpautomate_gallery_metabox' );
function wpautomate_gallery_metabox()
{
	$prefix = '_wpautomate_';
	$cmb_gallery_format = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-gallery-format',
		'title'         => esc_html__( 'Gallery Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );
	$cmb_gallery_format->add_field( array(
					 'name' => 'Post Format :Gallery',
					 'id'   => $prefix . 'post_format_gallery',
					 'type' => 'title',
					 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
					 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
	) );
	$cmb_gallery_format->add_field( array(
							'name'    => 'Upload Gallery Images',
							'id'      => $prefix . 'itb-gallery-format',
							'type'    => 'file_list',
							'before_row' => '<div class="metabox-accordion-content">', // start tab
							'after_row' =>'</div></div>'
	));
}

/*********************Gallery FORMAT ENDS********************/

/*********************Video FORMAT STARTS********************/

add_action( 'cmb2_admin_init', 'wpautomate_video_metabox' );
function wpautomate_video_metabox()
{
	$prefix = '_wpautomate_';
	$cmb_video_post = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-video-format',
		'title'         => esc_html__( 'Video Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );
	$cmb_video_post->add_field( array(
					 'name' => 'Post Format :Video',
					 'id'   => $prefix . 'post_format_video',
					 'type' => 'title',
					 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
					 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
	));
	$cmb_video_post->add_field( array(
							'name'    => 'Chose Video Type',
							'id'      => $prefix . 'itb-video-option',
							'type'    => 'radio_inline',
							'options' => array(
																'upload_video' => esc_html__( 'Uploaded Video', 'wpautomate' ),
																'embed_video'   => esc_html__( 'Embed Video', 'wpautomate' ),
														),
				'before_row' => '<div class="metabox-accordion-content">', // start tab
				'default'=>'upload_video'
	));
	$cmb_video_post->add_field(array(
						'name' => esc_html__( 'Add Video', 'wpautomate' ),
						'desc' => esc_html__( 'Put The video url Here Or upload Video', 'wpautomate' ),
						'id'   => $prefix . 'video_url',
						'type' => 'file',

	));
	$cmb_video_post->add_field( array(
						'name' => esc_html__( 'For YouTube Or Vimeo Video', 'wpautomate' ),
						'desc' => esc_html__( 'Use an YouTube or Vimeo page URL. The embed code will be automatically created.', 'wpautomate' ),
						'id'   => $prefix . 'emb_video',
						'type' => 'oembed',
						'after_row' =>'</div></div>'

	));
}

/*********************Video FORMAT ENDS********************/


/*********************Audio FORMAT STARTS********************/

add_action( 'cmb2_admin_init', 'wpautomate_audio_metabox' );
function wpautomate_audio_metabox()
{
	$prefix = '_wpautomate_';
	$cmb_audio_post = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-audio-format',
		'title'         => esc_html__( 'Audio Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );

		$cmb_audio_post->add_field( array(
						 'name' => esc_html__( 'Post Format :Audio','wpautomate'),
						 'id'   => $prefix . 'post_format_audio',
						 'type' => 'title',
						 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
						 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
			 ) );

	$cmb_audio_post->add_field( array(
							'name'    => esc_html__( 'Chose Audio Type','wpautomate'),
							'id'      => $prefix . 'itb-audio-option',
							'type'    => 'radio_inline',
							'options' => array(
																'upload_mp3' => esc_html__( 'Uploaded Mp3', 'wpautomate' ),
																'embed_mp3'   => esc_html__( 'Embed Mp3', 'wpautomate' ),
														),
							'before_row' => '<div class="metabox-accordion-content">', // start tab
							'default'=>'upload_mp3'
	) );
	$cmb_audio_post->add_field( array(
											'name' => esc_html__( 'Add audio', 'wpautomate' ),
											'desc' => esc_html__( 'Put The audio url Here Or upload audio', 'wpautomate' ),
											'id'   => $prefix . 'audio_url',
											'type' => 'file',

	) );
	$cmb_audio_post->add_field( array(
															'name' => esc_html__( 'Add Embed Audio URL', 'wpautomate' ),
															'desc' => esc_html__( 'To embed a Audio or another object, place its URL into this area.', 'wpautomate' ),
															'id'   => $prefix . 'audio-embed',
															'type' => 'oembed',
															'after_row' =>'</div></div>'

	) );

}

/*********************Audio FORMAT ENDS********************/

/*********************Link FORMAT STARTS********************/

add_action( 'cmb2_admin_init', 'wpautomate_link_metabox' );
function wpautomate_link_metabox()
{
	$prefix = '_wpautomate_';
	$cmb_link_post = new_cmb2_box( array(
		'id'            => $prefix . 'metabox-link-format',
		'title'         => esc_html__( 'Link Format Metabox', 'wpautomate' ),
		'object_types'  => array('post' ),
	) );



		$cmb_link_post->add_field( array(
			 'name' => esc_html__( 'Post Format :Link','wpautomate'),
			 'id'   => $prefix . 'post_format_link',
			 'type' => 'title',
			 'before_row' => '<div id="tab-2" class="metabox-accordion-container">',
			 'before_field'  => '<button type="button" class="handlediv button-link" aria-expanded="true"><span class="screen-reader-text">Toggle panel: Test Metabox</span><span class="toggle-indicator" aria-hidden="true"></span></button>',
		));

		$cmb_link_post->add_field(array(
				'name' => esc_html__( 'Enter Link', 'wpautomate' ),
				'desc' => esc_html__( 'Add a link for the "Link Post Format". The title of the post will link to the URL you`ve set.', 'wpautomate' ),
				'id'   => $prefix . 'link_text',
				'type' => 'text',
				'before_row' => '<div class="metabox-accordion-content">', // start tab
		));
		$cmb_link_post->add_field( array(
							'name'    => 'Set link target',
							'id'      => $prefix . 'itb-link-option',
							'desc'=>'Set the target of the link.',
							'type'    => 'radio',
							'options' => array(
															'new_tab' => esc_html__( '_blank: New window or tab', 'wpautomate' ),
															'same_tab'   => esc_html__( '_self: Same window or tab', 'wpautomate' ),
														),
							'default' => 'same_tab',
							'after_row' =>'</div></div>'
		));
}

/*********************Link FORMAT ENDS********************/

