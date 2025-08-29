jQuery(document).ready(function($){
// Uploading files
var file_frame;
var attachment;
 
  $('body').on('click','.ze-image-uploader',function( event ){

    var currentElm = $(this);
    //var parentContent = imagecurrentElm.parent('.widget-content');

 
    event.preventDefault();
 
    // If the media frame already exists, reopen it.
    if ( file_frame ) {
      file_frame.open();
      return;
    }
 
    // Create the media frame.
    file_frame = wp.media.frames.file_frame = wp.media({
      title: $( this ).data( 'uploader_title' ),
      button: {
        text: $( this ).data( 'uploader_button_text' ),
      },
      multiple: false  // Set to true to allow multiple files to be selected
    });
 
    // When an image is selected, run a callback.
    file_frame.on( 'select', function() {
      // We set multiple to false so only get one image from the uploader
      attachment = file_frame.state().get('selection').first().toJSON();
      console.log(attachment.url);
      //currentElm.next('.ze-image-preview').attr( 'src', attachment.url ).css( 'width', '150' );
 			currentElm.closest('.img-div').find('.ze-image-preview').attr( 'src', attachment.url ).css( 'width', '150' );
      // Do something with attachment.id and/or attachment.url here
      currentElm.closest('.img-div').find('.imageuploader').attr('value',attachment.url);

      //console.log(attachment);
    });
 
    // Finally, open the modal
    file_frame.open();
  });
  //---------color box---------*/
  var parent = $('body');
  if ($('body').hasClass('widgets-php')){
    parent = $('.widget-liquid-right');
  }
  jQuery(document).ready(function($) {
    parent.find('.color-field').wpColorPicker();
  });

  jQuery(document).on('widget-added', function(e, widget){
    widget.find('.color-field').wpColorPicker();
  });

  jQuery(document).on('widget-updated', function(e, widget){
    widget.find('.color-field').wpColorPicker();
  });
 
});

