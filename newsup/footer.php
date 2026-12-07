<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Newsup
 */
?>
    <div class="container-fluid missed-section mg-posts-sec-inner">
        <?php do_action('newsup_action_footer_missed'); ?>
    </div>
    <!--==================== FOOTER AREA ====================-->
    <footer class="footer back-img">
        <div class="overlay">
        <?php do_action('newsup_action_footer_widget_area'); 
        do_action('newsup_action_footer_bottom_area'); ?>
            <div class="mg-footer-copyright">
                <?php do_action('newsup_action_footer_copyright'); ?>
            </div>
        <!--/overlay-->
        </div>
    </footer>
    <!--/footer-->
  </div>
    <!--/wrapper-->
   <?php do_action('newsup_action_footer_scroller'); ?>
</div>
<?php wp_footer(); ?>
</body>
</html>