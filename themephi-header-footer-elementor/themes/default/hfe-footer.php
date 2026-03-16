        </div><!-- .content -->
    </div><!-- .main-container -->
<?php
/**
 * @since 1.0.0
 */
global $heartly_option;
if( is_404() ){
    return;
} else {
    do_action( 'hfe_footer_before' );
    do_action( 'hfe_footer' );
} ?>
</div><!-- #page -->
                </div><!-- #smooth-content -->
            </div><!-- #smooth-wrapper -->


 <?php wp_footer(); ?>
</body>
</html> 
