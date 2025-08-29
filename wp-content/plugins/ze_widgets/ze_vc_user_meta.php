<?php 
// User Meta 
add_action( 'show_user_profile', 'ze_vc_extra_user_profile_fields' );
add_action( 'edit_user_profile', 'ze_vc_extra_user_profile_fields' );
function ze_vc_extra_user_profile_fields( $user ) { ?>
  <table class="form-table">
    <tr>
      <th>
        <label for="designation"><?php esc_html_e('Designation','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="designation" id="designation" value="<?php echo esc_attr( get_the_author_meta( 'designation', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your designation','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="rating"><?php esc_html_e('User Rating','ze_vc'); ?></label>
      </th>
      <td>
      <?php $rate = get_the_author_meta( 'rating', $user->ID );?>
        <select name="rating" id="rating" >
        <option value="0">Give Rating</option>
          <option value="1" <?php if( $rate==1){ echo "selected";} ?>>1</option>
          <option value="2" <?php if($rate==2){ echo "selected";} ?>>2</option>
          <option value="3" <?php if($rate==3){ echo "selected";} ?>>3</option>
          <option value="4" <?php if($rate==4){ echo "selected";} ?>>4</option>
          <option value="5" <?php if($rate==5){ echo "selected";} ?>>5</option>
        <span class="description"><?php esc_html_e('Please give rating to the author','ze_vc'); ?></span>
      </td>
    </tr>
    <!-- <tr>
        <th><label for="user_meta_image"><?php esc_html_e('Upload author Image ','ze_vc'); ?></label></th>
        <td>
          <img id="image-preview"src="<?php echo esc_url( get_the_author_meta( 'user_meta_image', $user->ID ) ); ?>" style="width:150px;"><br />
          <!-- Outputs the text field and displays the URL of the image retrieved by the media uploader -->
          <!--input type="text" name="user_meta_image" id="user_meta_image" value="<?php echo esc_url_raw( get_the_author_meta( 'user_meta_image', $user->ID ) ); ?>" class="regular-text" />
          <!-- Outputs the save button -->
          <!--input type="file" class="additional-user-image" value="<?php esc_html_e( 'Upload Image', 'ze_vc' ); ?>" id="uploadimage"/><br />
          <span class="description"><?php esc_html_e( 'Upload an additional image for your user profile.', 'ze_vc' ); ?></span>
        </td>
    </tr> -->

    <tr>
      <th>
        <label for="facebooklinks"><?php esc_html_e('Facebook Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="facebooklinks" id="facebooklinks" value="<?php echo esc_attr( get_the_author_meta( 'facebooklinks', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Facebook Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="twitterlink"><?php esc_html_e('Twitter Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="twitterlink" id="twitterlink" value="<?php echo esc_attr( get_the_author_meta( 'twitterlink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Twitter Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="instagramlink"><?php esc_html_e('Instagram Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="instagramlink" id="instagramlink" value="<?php echo esc_attr( get_the_author_meta( 'instagramlink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Instagram Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="googlepluslink"><?php esc_html_e('Google + Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="googlepluslink" id="googlepluslink" value="<?php echo esc_attr( get_the_author_meta( 'googlepluslink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Google + Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="behancelink"><?php esc_html_e('Behance Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="behancelink" id="behancelink" value="<?php echo esc_attr( get_the_author_meta( 'behancelink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Behance Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="dribbblelink"><?php esc_html_e('Dribbble Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="dribbblelink" id="dribbblelink" value="<?php echo esc_attr( get_the_author_meta( 'dribbblelink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Dribbble Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="linkedinlink"><?php esc_html_e('Linkedin Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="linkedinlink" id="linkedinlink" value="<?php echo esc_attr( get_the_author_meta( 'linkedinlink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Linkedin Link','ze_vc'); ?></span>
      </td>
    </tr>
    <tr>
      <th>
        <label for="youtubelink"><?php esc_html_e('Youtube Link','ze_vc'); ?></label>
      </th>
      <td>
        <input type="text" name="youtubelink" id="youtubelink" value="<?php echo esc_attr( get_the_author_meta( 'youtubelink', $user->ID ) ); ?>" class="regular-text" /><br />
        <span class="description"><?php esc_html_e('Please enter your Youtube Link','ze_vc'); ?></span>
      </td>
    </tr>

  </table><?php 
}
add_action( 'personal_options_update', 'ze_vc_save_extra_user_profile_fields' );
add_action( 'edit_user_profile_update', 'ze_vc_save_extra_user_profile_fields' );

function ze_vc_save_extra_user_profile_fields( $user_id ) {
if ( !current_user_can( 'edit_user', $user_id ) ) 
{ 
  return false; 
}
update_user_meta( $user_id, 'designation', $_POST['designation'] );
update_user_meta( $user_id, 'rating', $_POST['rating'] );
update_user_meta( $user_id, 'youtubelink', $_POST['youtubelink'] );
update_user_meta( $user_id, 'linkedinlink', $_POST['linkedinlink'] );
update_user_meta( $user_id, 'dribbblelink', $_POST['dribbblelink'] );
update_user_meta( $user_id, 'behancelink', $_POST['behancelink'] );
update_user_meta( $user_id, 'googlepluslink', $_POST['googlepluslink'] );
update_user_meta( $user_id, 'instagramlink', $_POST['instagramlink'] );
update_user_meta( $user_id, 'twitterlink', $_POST['twitterlink'] );
update_user_meta( $user_id, 'facebooklinks', $_POST['facebooklinks'] );
update_user_meta( $user_id, 'user_meta_image', $_POST['user_meta_image'] );
}